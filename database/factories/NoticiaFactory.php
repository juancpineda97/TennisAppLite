<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Noticia;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Noticia>
 */
class NoticiaFactory extends Factory
{
    protected $model = Noticia::class;

    public function definition()
    {
		$user = User::inRandomOrder()->first();
		if (!$user) {
			$user = User::factory()->create();
		}

        $defaultImages = [
            'images/defaults/default-news-1.webp',
            'images/defaults/default-news-2.webp',
            'images/defaults/default-news-3.webp',
            'images/defaults/default-news-4.webp',
        ];

        return [
            'user_id' => $user->id,
            'foto' => $this->faker->randomElement($defaultImages),
            'titulo' => $this->faker->sentence,
            'texto' => $this->faker->paragraphs(10, true),
        ];
    }
}
