<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\LinkExpired;
use App\Exceptions\LinkNotFound;
use App\Models\Link;
use App\Services\LinkService;
use App\Support\PublicSlug;
use Illuminate\Http\RedirectResponse;

final class RedirectController extends Controller
{
    public function __construct(private readonly LinkService $links)
    {
    }

    public function __invoke(string $slug): RedirectResponse
    {
        $canonicalSlug = PublicSlug::resolve($slug);

        if ($canonicalSlug === null) {
            abort(404);
        }

        try {
            $link = $this->links->findBySlug($canonicalSlug);
        } catch (LinkNotFound) {
            abort(404);
        } catch (LinkExpired) {
            abort(410);
        }

        $this->links->recordAccess($link);

        $url = $link instanceof Link ? $link->original_url : $link->url;

        return redirect()->away($url, 302);
    }
}
