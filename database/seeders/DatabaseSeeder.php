<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Picture;
use App\Models\Property;
use App\Models\User;
use App\Models\UsersPage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::factory()->admin()->create([
            'name' => 'Admin User',
        ]);
        Property::factory()->create([
            'user_id' => $admin->id,
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Create editor user
        $editor = User::factory()->create([
            'name' => 'Editor User',
            'username' => 'editor',
            'email' => 'editor@example.com',
        ]);
        Property::factory()->create([
            'user_id' => $editor->id,
            'role' => 'editor',
            'status' => 'active',
        ]);

        // Create artist users with profiles
        $artists = [
            [
                'name' => 'Анна Миронова',
                'username' => 'anna_mironova',
                'email' => 'anna@example.com',
                'role' => 'editor',
                'info' => [
                    'description' => 'Исследует тему повседневности и света. Работает с маслом и акрилом. Её работы отличаются нежностью и вниманием к деталям.',
                    'slogan' => 'Свет в каждом движении кисти',
                    'location' => 'Москва',
                    'website' => 'https://anna-mironova.art',
                    'social' => [
                        'instagram' => '@anna_mironova_art',
                        'twitter' => '@anna_mironova',
                    ],
                ],
            ],
            [
                'name' => 'Игорь Соколов',
                'username' => 'igor_sokolov',
                'email' => 'igor@example.com',
                'role' => 'editor',
                'info' => [
                    'description' => 'Специализируется на пейзажах и архитектурных формах. Любит работать на пленэре, улавливая мгновенное состояние природы.',
                    'slogan' => 'Природа — лучший художник',
                    'location' => 'Санкт-Петербург',
                    'website' => 'https://igor-sokolov.art',
                    'social' => [
                        'instagram' => '@igor_sokolov_art',
                        'twitter' => '@igor_sokolov',
                    ],
                ],
            ],
            [
                'name' => 'Елена Власова',
                'username' => 'elena_vlasova',
                'email' => 'elena@example.com',
                'role' => 'editor',
                'info' => [
                    'description' => 'Сюрреалистические композиции, вдохновленные снами. Соединяет реальность и фантазию в едином полотне.',
                    'slogan' => 'Мечты на холсте',
                    'location' => 'Казань',
                    'website' => 'https://elena-vlasova.art',
                    'social' => [
                        'instagram' => '@elena_vlasova_art',
                        'twitter' => '@elena_vlasova',
                    ],
                ],
            ],
            [
                'name' => 'Дмитрий Кот',
                'username' => 'dmitry_kot',
                'email' => 'dmitry@example.com',
                'role' => 'user',
                'info' => [
                    'description' => 'Минимализм и работа с однотонными пространствами. Ищет красоту в простоте.',
                    'slogan' => 'Меньше — значит больше',
                    'location' => 'Екатеринбург',
                    'website' => 'https://dmitry-kot.art',
                    'social' => [
                        'instagram' => '@dmitry_kot_art',
                        'twitter' => '@dmitry_kot',
                    ],
                ],
            ],
        ];

        foreach ($artists as $artistData) {
            $info = $artistData['info'];
            $role = $artistData['role'];
            unset($artistData['info'], $artistData['role']);

            $user = User::factory()->create($artistData);

            Property::factory()->create([
                'user_id' => $user->id,
                'role' => $role,
                'status' => 'active',
            ]);

            $page = Page::factory()->create([
                'user_id' => $user->id,
                'info' => $info,
                'page_visibility' => true,
            ]);

            // Create 3-5 pictures per artist
            $pictureCount = fake()->numberBetween(3, 5);
            $pictures = Picture::factory()->count($pictureCount)->create([
                'user_id' => $user->id,
            ]);

            // Link pictures to page via users_pages
            foreach ($pictures as $picture) {
                UsersPage::factory()->create([
                    'user_id' => $user->id,
                    'page_id' => $page->page_id,
                    'picture_id' => $picture->picture_preset_id,
                ]);
            }
        }

        // Create additional regular users
        User::factory(5)->create()->each(function ($user) {
            Property::factory()->create([
                'user_id' => $user->id,
                'role' => 'user',
                'status' => 'active',
            ]);
        });

        // Create some public pictures not linked to pages (for gallery)
        $users = User::all();
        Picture::factory(10)->create([
            'user_id' => $users->random()->id,
            'visibility' => 'public',
        ]);
    }
}
