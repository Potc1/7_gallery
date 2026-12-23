<?php

namespace Database\Factories;

use App\Models\UsersPage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UsersPage>
 */
class UsersPageFactory extends Factory
{
    protected $model = UsersPage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'page_id' => null, // Will be set in seeder
            'user_id' => null, // Will be set in seeder
            'picture_id' => null, // Will be set in seeder
        ];
    }
}
