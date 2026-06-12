<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AppService;
use Illuminate\Contracts\View\View;

/**
 * Renders the admin dashboard landing page with operational analytics cards.
 */
class DashboardController extends Controller
{
    public function __construct(protected AppService $appService)
    {
    }

    public function index(): View
    {
        return view('admin.dashboard', [
            'stats'      => $this->appService->dashboardStats(),
            'recentApps' => $this->appService->paginateForAdmin(5),
        ]);
    }
}
