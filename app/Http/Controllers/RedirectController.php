<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\LinkExpired;
use App\Exceptions\LinkNotFound;
use App\Models\Link;
use App\Services\LinkService;
use Illuminate\Http\RedirectResponse;

final class RedirectController extends Controller
{
    public function __construct(private readonly LinkService $links)
    {
    }

    public function __invoke(string $slug): RedirectResponse
    {
        try {
            $link = $this->links->findBySlug($slug);
        } catch (LinkNotFound) {
            abort(404);
        } catch (LinkExpired) {
            abort(410);
        }

        $url = $link instanceof Link ? $link->original_url : $link->url;

        return redirect()->away($url, 302);
    }
}
