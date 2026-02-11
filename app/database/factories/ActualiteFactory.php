<?php

namespace Database\Factories;

use App\Models\Actualite;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Actualite>
 */
class ActualiteFactory extends Factory
{
    protected $model = Actualite::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Générer parfois une image placeholder, parfois null
        $hasImage = $this->faker->boolean(30); // 30% de chance d'avoir une image
        
        return [
            'title' => $this->faker->sentence(6),
            'content' => $this->faker->paragraphs(3, true),
            'title_en' => $this->faker->sentence(6),
            'content_en' => $this->faker->paragraphs(3, true),
            'date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'image' => $hasImage ? 'actualites/placeholder-' . $this->faker->numberBetween(1, 10) . '.jpg' : null,
        ];
    }
}




