<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function show($tenantId, $branchId)
    {
        $data = $this->dashboardService->cachedBranchDashboard($tenantId, $branchId);
        return response()->json($data);
    }
}
