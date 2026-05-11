<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();
        $bookCount = $user?->books()->count() ?? 0;

        return view('dashboard', [
            'bookCount' => $bookCount,
        ]);
    }
}
