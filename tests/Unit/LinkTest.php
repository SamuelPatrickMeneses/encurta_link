<?php

namespace Tests\Unit;

use App\Models\Link;
use App\Support\PublicSlug;
use Carbon\CarbonImmutable;
use Tests\TestCase;

class LinkTest extends TestCase
{
    public function testShortUrlForBuildsExpectedPath(): void
    {
        $slug = 'abc123';

        $url = Link::shortUrlFor($slug);

        $this->assertStringContainsString('/r/' . PublicSlug::encode($slug), $url);
    }

    public function testLinkIsExpiredWhenExpiresAtIsPast(): void
    {
        $link = new Link([
            'slug' => 'abc123',
            'original_url' => 'https://exemplo.com',
            'expires_at' => CarbonImmutable::now()->subMinute(),
        ]);

        $this->assertTrue($link->isExpired());
    }

    public function testLinkIsNotExpiredWhenExpiresAtIsNull(): void
    {
        $link = new Link([
            'slug' => 'abc123',
            'original_url' => 'https://exemplo.com',
            'expires_at' => null,
        ]);

        $this->assertFalse($link->isExpired());
    }

    public function testLinkIsNotExpiredWhenExpiresAtIsFuture(): void
    {
        $link = new Link([
            'slug' => 'abc123',
            'original_url' => 'https://exemplo.com',
            'expires_at' => CarbonImmutable::now()->addDay(),
        ]);

        $this->assertFalse($link->isExpired());
    }
}
