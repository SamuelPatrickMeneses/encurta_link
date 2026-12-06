<?php

declare(strict_types=1);

namespace Tests\Feature\Links;

use App\Models\Link;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class LinkShortUrlTest extends TestCase
{
    public function testUrlCurtaUsaODominioDaAplicacao(): void
    {
        URL::forceRootUrl('https://encurta.test');
        URL::forceScheme('https');

        $link = new Link(['slug' => 'Ab3x']);

        $this->assertSame('https://encurta.test/r/QWIzeA', $link->shortUrl());
        $this->assertSame('https://encurta.test/r/SzltUA', Link::shortUrlFor('K9mP'));
    }
}
