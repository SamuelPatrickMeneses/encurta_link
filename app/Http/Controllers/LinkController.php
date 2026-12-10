<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreLinkRequest;
use App\Models\Link;
use App\Models\User;
use App\Services\LinkService;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class LinkController extends Controller
{
    private const DEFAULT_EXPIRATION_DAYS = 30;

    public function __construct(private readonly LinkService $links)
    {
    }

    public function store(StoreLinkRequest $request): RedirectResponse|Response
    {
        $user = $request->user();

        if (! $user instanceof User) {
            abort(401);
        }

        $url = $request->string('url')->toString();
        $expiresAt = $this->expiresAt($request);
        $slug = $this->links->generate($url, (int) $user->id, $expiresAt);

        $link = [
            'slug' => $slug,
            'url' => $url,
            'clicks' => 0,
            'status' => $this->statusFor($expiresAt),
            'short_url' => Link::shortUrlFor($slug),
        ];

        if ($request->hasHeader('HX-Request')) {
            return response()
                ->view('links._card', ['link' => $link])
                ->header('HX-Trigger', 'link-created');
        }

        return redirect()
            ->route('dashboard')
            ->with('created_link', [
                'slug' => $slug,
                'url' => $url,
                'expires_at' => $expiresAt?->toIso8601String(),
            ]);
    }

    public function toggleMonitoring(Link $link, Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user instanceof User || $link->user_id !== $user->id) {
            abort(403);
        }

        $request->validate([
            'enabled' => ['required', 'boolean'],
        ]);

        $this->links->toggleMonitoring($link, $request->boolean('enabled'));

        return back();
    }

    private function expiresAt(StoreLinkRequest $request): ?CarbonImmutable
    {
        if ($request->boolean('never_expires')) {
            return null;
        }

        $value = $request->validated('expires_at');

        if (! is_string($value) || $value === '') {
            return CarbonImmutable::now()->addDays(self::DEFAULT_EXPIRATION_DAYS);
        }

        return CarbonImmutable::parse($value);
    }

    private function statusFor(?CarbonInterface $expiresAt): string
    {
        if ($expiresAt === null) {
            return 'Ativo';
        }

        return 'Expira em ' . $expiresAt->diffForHumans();
    }
}
