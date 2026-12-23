<?php

namespace App\Console\Commands;

use App\Models\Page;
use App\Models\Property;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateAdminUser extends Command
{
    protected $signature = 'app:create-admin-user
                            {--name=Admin : Имя администратора}
                            {--username=admin : Username}
                            {--email=admin@example.com : Email}
                            {--password= : Пароль (если не указан, сгенерируется случайный)}
                            {--force : Пересоздать, если пользователь существует}';

    protected $description = 'Создать администратора';

    public function handle(): int
    {
        $name = $this->option('name');
        $username = $this->option('username');
        $email = $this->option('email');
        $password = $this->option('password') ?? \Str::random(16);
        $force = $this->option('force');

        // Check if admin already exists
        $existingUser = User::where('username', $username)->orWhere('email', $email)->first();

        if ($existingUser) {
            if ($force) {
                $this->warn("Пользователь с username '$username' или email '$email' уже существует. Удаляем...");
                $existingUser->delete();
            } else {
                $this->error("Пользователь с username '$username' или email '$email' уже существует!");
                $this->info("Используйте --force для пересоздания.");
                return 1;
            }
        }

        $this->info("Создание администратора...");

        // Create user
        $user = User::create([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($password),
            'email_verified_at' => now(),
        ]);

        // Create admin properties
        Property::create([
            'user_id' => $user->id,
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Create default page
        Page::create([
            'user_id' => $user->id,
            'info' => [
                'bio' => 'Администратор галереи',
                'slogan' => 'Управление платформой',
                'location' => '',
                'website' => '',
                'social' => [],
            ],
            'page_visibility' => true,
        ]);

        $this->newLine();
        $this->info('✅ Администратор успешно создан!');
        $this->newLine();
        $this->table(
            ['Параметр', 'Значение'],
            [
                ['ID', $user->id],
                ['Имя', $user->name],
                ['Username', $user->username],
                ['Email', $user->email],
                ['Пароль', $password],
                ['Роль', 'admin'],
                ['Статус', 'active'],
            ]
        );
        $this->newLine();
        $this->warn('⚠️  Сохраните пароль в безопасном месте! Он не будет показан снова.');

        return 0;
    }
}
