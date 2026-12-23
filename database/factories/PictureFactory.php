<?php

namespace Database\Factories;

use App\Models\Picture;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Picture>
 */
class PictureFactory extends Factory
{
    protected $model = Picture::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titles = [
            'Между небом и водой', 'Три груши', 'Свет в мастерской', 'Отражения',
            'Полевые цветы', 'Линия холмов', 'После полудня', 'Тёплая земля',
            'Утренний туман', 'Вечерний закат', 'Шум дождя', 'Тишина ночи',
            'Забытый сад', 'Городские огни', 'Морская брама', 'Лесная тропинка',
        ];

        $descriptions = [
            'Исследует тему повседневности и света. Работает с маслом и акрилом.',
            'Специализируется на пейзажах и архитектурных формах.',
            'Сюрреалистические композиции, вдохновленные снами.',
            'Минимализм и работа с однотонными пространствами.',
            'Абстрактное выражение эмоций через цвет.',
            'Реалистичное изображение природы.',
        ];

        $existingImages = [1, 2, 3, 4, 5, 6, 7, 8, 9, 653];

        return [
            'user_id' => null, // Will be set in seeder
            'picture_path' => 'assets/images/pic' . fake()->randomElement($existingImages) . '.png',
            'title' => fake()->randomElement($titles),
            'description' => fake()->randomElement($descriptions),
            'visibility' => fake()->randomElement(['public', 'private']),
        ];
    }
}
