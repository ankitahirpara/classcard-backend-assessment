<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Invoice;
use App\Models\User;
use App\Models\Attendance;

class DashboardService
{
    /**
     * Get dashboard data for a branch with caching.
     */
    public function cachedBranchDashboard(int $tenantId, int $branchId): array
    {
        $cacheKey = "dashboard:{$tenantId}:branch:{$branchId}";

        return Cache::remember($cacheKey, now()->addMinutes(5), function () use ($tenantId, $branchId) {
            return $this->getBranchDashboard($tenantId, $branchId);
        });
    }

    /**
     * Compute dashboard data (DB queries).
     */
    private function getBranchDashboard(int $tenantId, int $branchId): array
    {
        $start = Carbon::now()->startOfMonth();
        $end   = Carbon::now()->endOfMonth();

        // Total revenue (paid invoices this month)
        $revenue = Invoice::where('tenant_id', $tenantId)
            ->where('branch_id', $branchId)
            ->where('status', 'paid')
            ->whereBetween('created_at', [$start, $end])
            ->sum('amount');

        // Unpaid invoices (all-time)
        $unpaid = Invoice::where('tenant_id', $tenantId)
            ->where('branch_id', $branchId)
            ->where('status', '!=', 'paid')
            ->sum('amount');

        // New users (this month)
        $newUsers = User::where('tenant_id', $tenantId)
            ->where('branch_id', $branchId)
            ->whereBetween('created_at', [$start, $end])
            ->count();

        // Attendance breakdown (this month)
        $attendance = Attendance::selectRaw('status, COUNT(*) as total')
            ->where('tenant_id', $tenantId)
            ->where('branch_id', $branchId)
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('status')
            ->pluck('total', 'status');

        return compact('revenue', 'unpaid', 'newUsers', 'attendance');
    }
}
