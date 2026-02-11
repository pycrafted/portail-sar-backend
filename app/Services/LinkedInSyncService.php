<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class LinkedInSyncService
{
    protected string $baseUrl = 'https://api.linkedin.com/v2';
    protected ?string $accessToken = null;
    protected ?string $orgUrn = null;

    public function __construct()
    {
        $this->accessToken = config('linkedin.access_token');
        $this->orgUrn = config('linkedin.org_urn');
    }

    /**
     * Rafraîchit le token si refresh_token est configuré.
     */
    public function refreshTokenIfNeeded(): bool
    {
        $refreshToken = config('linkedin.refresh_token');
        if (!$refreshToken) {
            return (bool) $this->accessToken;
        }

        $response = Http::asForm()->post('https://www.linkedin.com/oauth/v2/accessToken', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $refreshToken,
            'client_id' => config('linkedin.client_id'),
            'client_secret' => config('linkedin.client_secret'),
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $this->accessToken = $data['access_token'] ?? null;
            if ($this->accessToken && isset($data['expires_in'])) {
                Log::info('LinkedIn: token rafraîchi avec succès');
            }
            return (bool) $this->accessToken;
        }

        Log::warning('LinkedIn: échec du refresh token', ['body' => $response->body()]);
        return (bool) $this->accessToken;
    }

    /**
     * Récupère l'URN de l'organisation (page entreprise) si non en config.
     */
    public function getOrganizationUrn(): ?string
    {
        if ($this->orgUrn) {
            return $this->orgUrn;
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->accessToken,
            'X-Restli-Protocol-Version' => '2.0.0',
        ])->get($this->baseUrl . '/organizationalEntityAcls', [
            'q' => 'roleAssignee',
        ]);

        if (!$response->successful()) {
            Log::warning('LinkedIn: impossible de récupérer l’organisation', ['body' => $response->body()]);
            return null;
        }

        $data = $response->json();
        $elements = $data['elements'] ?? [];
        if (empty($elements)) {
            return null;
        }

        $this->orgUrn = $elements[0]['organizationalTarget'] ?? null;
        return $this->orgUrn;
    }

    /**
     * Récupère les posts de la page entreprise.
     *
     * @return array<int, array{title: string, content: string, date: string, image: string|null, linkedin_url: string}>
     */
    public function fetchPosts(): array
    {
        if (!$this->accessToken && !$this->refreshTokenIfNeeded()) {
            Log::warning('LinkedIn: aucun token configuré (LINKEDIN_ACCESS_TOKEN ou LINKEDIN_REFRESH_TOKEN)');
            return [];
        }

        $orgUrn = $this->getOrganizationUrn();
        if (!$orgUrn) {
            Log::warning('LinkedIn: URN organisation introuvable');
            return [];
        }

        $encodedUrn = urlencode($orgUrn);
        $url = $this->baseUrl . '/ugcPosts?q=authors&authors=List(' . $encodedUrn . ')&sortBy=LAST_MODIFIED';

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->accessToken,
            'X-Restli-Protocol-Version' => '2.0.0',
        ])->get($url);

        if (!$response->successful()) {
            Log::warning('LinkedIn: échec récupération posts', ['status' => $response->status(), 'body' => $response->body()]);
            return [];
        }

        $data = $response->json();
        $elements = $data['elements'] ?? [];
        $posts = [];

        foreach ($elements as $index => $post) {
            try {
                $item = $this->parsePost($post, $index);
                if ($item) {
                    $posts[] = $item;
                }
            } catch (\Throwable $e) {
                Log::warning('LinkedIn: erreur parsing post', ['error' => $e->getMessage(), 'post_id' => $post['id'] ?? null]);
            }
        }

        return $posts;
    }

    /**
     * Parse un post LinkedIn : texte, date, URL, image (ou null si vidéo/carousel).
     */
    protected function parsePost(array $post, int $index): ?array
    {
        $shareContent = $post['specificContent']['com.linkedin.ugc.ShareContent'] ?? null;
        if (!$shareContent) {
            return null;
        }

        $text = $shareContent['shareCommentary']['text'] ?? '';
        $postId = $post['id'] ?? '';
        $linkedinUrl = 'https://www.linkedin.com/feed/update/' . $postId;

        $title = $this->makeTitle($text);
        $date = $this->extractDate($post);

        $mediaList = $shareContent['media'] ?? [];
        $imagePath = null;

        if (count($mediaList) === 1) {
            $media = $mediaList[0];
            $status = $media['status'] ?? null;
            if ($status !== 'READY') {
                $imageUrl = $this->extractSingleImageUrl($media);
                if ($imageUrl) {
                    $imagePath = $this->downloadImage($imageUrl, $postId, $index);
                }
            }
        }
        if (count($mediaList) !== 1) {
            $imagePath = null;
        }

        return [
            'title' => $title,
            'content' => $text,
            'date' => $date,
            'image' => $imagePath,
            'linkedin_url' => $linkedinUrl,
        ];
    }

    protected function makeTitle(string $text): string
    {
        $firstLine = trim(explode("\n", $text)[0] ?? '');
        if (mb_strlen($firstLine) > 200) {
            return mb_substr($firstLine, 0, 197) . '...';
        }
        return $firstLine ?: 'Actualité';
    }

    protected function extractDate(array $post): string
    {
        $created = $post['createdAt'] ?? $post['lastModifiedAt'] ?? null;
        if ($created) {
            $ts = is_numeric($created) ? (int) $created : null;
            if ($ts) {
                return date('Y-m-d', $ts / 1000);
            }
        }
        return date('Y-m-d');
    }

    /**
     * Extrait l'URL d'une image d'un média (une seule image, pas vidéo).
     */
    protected function extractSingleImageUrl(array $media): ?string
    {
        $thumbnails = $media['thumbnails'] ?? [];
        if (!empty($thumbnails)) {
            $last = end($thumbnails);
            return $last['url'] ?? null;
        }
        return $media['originalUrl'] ?? null;
    }

    /**
     * Télécharge une image et retourne le chemin relatif (actualites/xxx.jpg) ou null.
     */
    protected function downloadImage(string $url, string $postId, int $index): ?string
    {
        try {
            $response = Http::timeout(15)->get($url);
            if (!$response->successful()) {
                return null;
            }

            $sanitized = preg_replace('/[^a-zA-Z0-9_-]/', '_', $postId);
            $filename = 'post_' . $index . '_' . date('Ymd_His') . '.jpg';
            $dir = 'actualites';
            $path = public_path('media/' . $dir . '/' . $filename);

            if (!is_dir(dirname($path))) {
                mkdir(dirname($path), 0755, true);
            }

            file_put_contents($path, $response->body());
            return $dir . '/' . $filename;
        } catch (\Throwable $e) {
            Log::warning('LinkedIn: échec téléchargement image', ['url' => $url, 'error' => $e->getMessage()]);
            return null;
        }
    }
}
