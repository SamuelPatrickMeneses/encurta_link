<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Link;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoLinksSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $admin = User::query()->where('email', 'admin@encurta.test')->first();

        if (! $admin instanceof User) {
            return;
        }

        $links = [
            [
                'slug' => 'Ab3x',
                'url' => 'https://laravel.com/docs',
                'expires_at' => null,
            ],
            [
                'slug' => 'K9mP',
                'url' => 'https://github.com',
                'expires_at' => null,
            ],
            [
                'slug' => 'Q2vN',
                'url' => 'https://www.php.net',
                'expires_at' => null,
            ],
            [
                'slug' => 'Z7tR',
                'url' => 'https://tailwindcss.com',
                'expires_at' => now()->addDays(3),
            ],
        ];

        foreach ($links as $link) {
            $model = Link::withTrashed()->updateOrCreate(
                ['slug' => $link['slug']],
                [
                    'original_url' => $link['url'],
                    'user_id' => $admin->id,
                    'expires_at' => $link['expires_at'],
                ],
            );

            if ($model->trashed()) {
                $model->restore();
            }
        }
    }
}
