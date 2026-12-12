<?php

namespace App\Http\Controllers;

use App\Http\Requests\Homepage\HomePageFilterRequest;
use App\Services\HomepageService;
use Illuminate\View\View;

class HomepageController extends Controller {
    public function __construct(
        private readonly HomepageService $homepageService
    ) {}

    public function index(HomePageFilterRequest $request):View {
        $activeRole = $request->resolveRole();
        $dashboardData = $this-> homepageService->getDashboardData($activeRole);

        return view('homepage.index', [
            'activeRole' => $activeRole,
            'dashboard' => $dashboardData,
        ]);
    }
}
