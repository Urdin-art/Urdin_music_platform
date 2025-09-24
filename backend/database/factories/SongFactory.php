<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Song>
 */
class SongFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'author' => $this->faker->name(),
            'album' => $this->faker->words(2, true),
            'duration' => $this->faker->numberBetween(120, 300),
            'mp3_path' => $this->faker->url() . '.mp3',
            'jpg_path' => $this->faker->imageUrl(),
            'mp4_path' => $this->faker->url() . '.mp4',
            'png_path' => $this->faker->imageUrl(),
            'vtt_path' => $this->faker->url() . '.vtt',
        ];
    }
}
