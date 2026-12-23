<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    protected $model = Page::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null, // Will be set in seeder
            'info' => [
                'description' => fake()->paragraph(3),
                'slogan' => fake()->sentence(6),
                'location' => fake()->city(),
                'website' => fake()->url(),
                'social' => [
                    'instagram' => '@' . fake()->userName(),
                    'twitter' => '@' . fake()->userName(),
                ],
            ],
            'page_visibility' => fake()->boolean(80), // 80% visible
        ];
    }
}
