<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $users = [
            [
                'name' => 'Admin de Teste',
                'email' => 'admin@encurta.test',
                'password' => 'password',
            ],
            [
                'name' => 'Samuel de Teste',
                'email' => 'samuel@encurta.test',
                'password' => 'password',
            ],
            [
                'name' => 'Usuário Demo',
                'email' => 'demo@encurta.test',
                'password' => 'demo1234',
            ],
        ];

        foreach ($users as $user) {
            $model = User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make($user['password']),
                ],
            );

            $model->forceFill(['email_verified_at' => now()])->save();
        }
    }
}
