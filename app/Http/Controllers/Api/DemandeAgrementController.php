<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DemandeAgrement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DemandeAgrementController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'company_name'    => 'required|string',
            'domaines'        => 'required|string',   // JSON string
            'sig_nom'         => 'required|string',
            'sig_email'       => 'required|email',
            'raison_sociale'  => 'required|string',
            'adresse'         => 'required|string',
            'telephone'       => 'required|string',
            'statut_juridique'=> 'required|string',
        ]);

        $data = [
            // Étape 1
            'company_name'        => $request->input('company_name'),
            'domaines'            => json_decode($request->input('domaines', '[]'), true),
            'activite_principale' => $request->input('activite_principale'),
            'activite_concernee'  => $request->input('activite_concernee'),
            'marques_rep'         => $request->input('marques_rep'),
            'contacts'            => json_decode($request->input('contacts', '[]'), true),
            'sig_nom'             => $request->input('sig_nom'),
            'sig_prenom'          => $request->input('sig_prenom'),
            'sig_fonction'        => $request->input('sig_fonction'),
            'sig_tel'             => $request->input('sig_tel'),
            'sig_fax'             => $request->input('sig_fax'),
            'sig_email'           => $request->input('sig_email'),
            'sig_date'            => $request->input('sig_date') ?: null,
            'sig_signature'       => $request->input('sig_signature'),

            // Étape 2
            'raison_sociale'      => $request->input('raison_sociale'),
            'adresse'             => $request->input('adresse'),
            'ville'               => $request->input('ville'),
            'code_postal'         => $request->input('code_postal'),
            'pays'                => $request->input('pays'),
            'telephone'           => $request->input('telephone'),
            'fax'                 => $request->input('fax'),
            'site_web'            => $request->input('site_web'),
            'statut_juridique'    => $request->input('statut_juridique'),
            'num_rc'              => $request->input('num_rc'),
            'ninea'               => $request->input('ninea'),
            'capital'             => $request->input('capital'),
            'num_compte'          => $request->input('num_compte'),
            'ref_bancaires'       => $request->input('ref_bancaires'),
            'appartient_groupe'   => $request->input('appartient_groupe'),
            'nom_groupe'          => $request->input('nom_groupe'),
            'cga_sans'            => $request->input('cga_sans'),
            'cga_avec'            => $request->input('cga_avec'),

            // Étape 3
            'fournisseurs'        => json_decode($request->input('fournisseurs', '[]'), true),
            'rh'                  => json_decode($request->input('rh', '{}'), true),
            'periode_exercice'    => $request->input('periode_exercice'),
            'date_debut'          => $request->input('date_debut') ?: null,
            'date_cloture'        => $request->input('date_cloture') ?: null,
            'sys_os'              => $request->input('sys_os'),
            'sys_os_fourn'        => $request->input('sys_os_fourn'),
            'sys_log'             => $request->input('sys_log'),
            'sys_log_fourn'       => $request->input('sys_log_fourn'),
            'sys_mail'            => $request->input('sys_mail'),
            'sys_mail_fourn'      => $request->input('sys_mail_fourn'),
            'sys_net'             => $request->input('sys_net'),
            'sys_net_fourn'       => $request->input('sys_net_fourn'),

            // Étape 4
            'experiences'         => json_decode($request->input('experiences', '[]'), true),
            'supervision_org'     => $request->input('supervision_org'),
            'supervision_presence'=> $request->input('supervision_presence'),
            'accidents_rapports'  => $request->input('accidents_rapports'),
            'qualif_prevention'   => $request->input('qualif_prevention'),
            'epi_adequats'        => $request->input('epi_adequats'),

            // Étape 5
            'referentiel_reconnu' => $request->input('referentiel_reconnu'),
            'referentiel_lequel'  => $request->input('referentiel_lequel'),
            'iso14001'            => $request->input('iso14001'),
            'sies_isrs'           => $request->input('sies_isrs'),
            'mase'                => $request->input('mase'),
            'autre_systeme'       => $request->input('autre_systeme'),
            'autre_systeme_prec'  => $request->input('autre_systeme_prec'),
            'politique_secu'      => $request->input('politique_secu'),
            'personnel_consignes' => $request->input('personnel_consignes'),
            'carnets_accidents'   => $request->input('carnets_accidents'),
            'carnets_numeros'     => $request->input('carnets_numeros'),
        ];

        // Fichiers uploadés — stockés dans storage/app/public/demande-agrements/{id}/
        // On crée d'abord la demande, puis on déplace les fichiers avec l'id
        $demande = DemandeAgrement::create($data);

        $fileFields = [
            'file_quitus', 'file_plaquette', 'file_organigramme', 'file_qualifications',
            'file_assurance', 'file_rc_ninea', 'file_attestation_css', 'file_attestation_ipres',
            'file_attestation_fisc', 'file_attestation_insp', 'file_agences',
            'file_carnet_accident', 'file_cga_signees', 'file_cert_qualite',
            'file_cert_env', 'file_cert_secu', 'file_charte_env', 'file_charte_qualite',
            'file_charte_secu_nc', 'file_credit_douanes', 'file_agrement_douanes',
        ];

        $fileUpdates = [];
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $path = $file->storeAs(
                    "demande-agrements/{$demande->id}",
                    $field . '_' . time() . '.' . $file->getClientOriginalExtension(),
                    'public'
                );
                $fileUpdates[$field] = $path;
            }
        }

        if (!empty($fileUpdates)) {
            $demande->update($fileUpdates);
        }

        return response()->json([
            'success' => true,
            'message' => 'Votre demande d\'agrément a été soumise avec succès. Vous serez contacté(e) prochainement.',
            'id'      => $demande->id,
        ], 201);
    }
}
