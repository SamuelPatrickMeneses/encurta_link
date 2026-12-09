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
                'url' => 'https://exemplo.com/campanha-de-lancamento',
                'expires_at' => null,
            ],
            [
                'slug' => 'K9mP',
                'url' => 'https://exemplo.com/artigo/guia-de-links',
                'expires_at' => null,
            ],
            [
                'slug' => 'Q2vN',
                'url' => 'https://exemplo.com/evento/inscricao',
                'expires_at' => null,
            ],
            [
                'slug' => 'Z7tR',
                'url' => 'https://exemplo.com/relatorio-trimestral',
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
