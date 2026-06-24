<?php

declare(strict_types=1);

namespace App\View\Composers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

final class MenuComposer
{
    public function compose(View $view): void
    {
        $items = collect(config('menu', []))
            ->filter(function (array $item) {
                if (! empty($item['admin_only']) && ! Auth::user()?->isAdmin()) {
                    return false;
                }

                return true;
            })
            ->values()
            ->all();

        $view->with('menuItems', $items);
    }
}
