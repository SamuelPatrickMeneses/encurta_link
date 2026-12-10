<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\PublicSlug;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $slug
 * @property string $original_url
 * @property int|null $user_id
 * @property CarbonImmutable|null $expires_at
 * @property bool $traffic_monitoring_enabled
 * @property int $clicks
 * @property CarbonImmutable|null $deleted_at
 * @property CarbonImmutable $created_at
 * @property CarbonImmutable $updated_at
 */
#[Fillable(['slug', 'original_url', 'user_id', 'expires_at', 'traffic_monitoring_enabled'])]
class Link extends Model
{
    use SoftDeletes;

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function shortUrl(): string
    {
        return self::shortUrlFor($this->slug);
    }

    public static function shortUrlFor(string $slug): string
    {
        return url('/r/' . PublicSlug::encode($slug));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'traffic_monitoring_enabled' => 'boolean',
            'clicks' => 'integer',
        ];
    }
}
