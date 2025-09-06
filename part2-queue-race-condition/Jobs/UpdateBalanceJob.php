<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class UpdateBalanceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $userId;
    public int $tenantId;
    public int $sequence;

    /**
     * Create a new job instance.
     */
    public function __construct(int $tenantId, int $userId, int $sequence)
    {
        $this->tenantId = $tenantId;
        $this->userId   = $userId;
        $this->sequence = $sequence;

        // Partitioned queue (8 buckets based on user_id % 8)
        $bucket = $userId % 8;
        $this->onQueue('user-partition-' . $bucket);
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $expectedKey = "u:{$this->userId}:seq:expected";
        $expected    = (int) (Redis::get($expectedKey) ?? 1);

        // Ensure correct ordering: only run if sequence matches expected
        if ($this->sequence !== $expected) {
            $this->release(2); 
            return;
        }

        // Funnel lock: only one balance update per user at a time
        Redis::funnel("lock:user:{$this->userId}:balance")
            ->limit(1)
            ->then(function () {
                DB::transaction(function () {
                    $total = DB::table('invoices')
                        ->where('tenant_id', $this->tenantId)
                        ->where('user_id', $this->userId)
                        ->sum(DB::raw('amount - paid_amount'));

                    DB::table('users')
                        ->where('tenant_id', $this->tenantId)
                        ->where('id', $this->userId)
                        ->update(['balance' => $total]);
                });

                Redis::incr("u:{$this->userId}:seq:expected");
            });
    }
}
