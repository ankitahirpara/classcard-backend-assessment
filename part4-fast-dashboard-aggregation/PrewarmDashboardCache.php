<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DashboardService;
use Illuminate\Support\Facades\DB;

class PrewarmDashboardCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Example usage:
     *   php artisan dashboard:prewarm
     */
    protected $signature = 'dashboard:prewarm';

    /**
     * The console command description.
     */
    protected $description = 'Pre-warm dashboard cache for all tenants and branches';

    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        parent::__construct();
        $this->dashboardService = $dashboardService;
    }

    public function handle(): int
    {
        $this->info('Pre-warming dashboard cache...');

        // Get all tenant+branch combinations
        $branches = Branch::select('id', 'tenant_id')->get();

        foreach ($branches as $branch) {
            $this->dashboardService->cachedBranchDashboard(
                $branch->tenant_id,
                $branch->id
            );
            $this->line("✅ Cached dashboard for tenant {$branch->tenant_id}, branch {$branch->id}");
        }

        $this->info('Dashboard cache pre-warm complete.');
        return Command::SUCCESS;
    }
}
