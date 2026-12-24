<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Services\TenantDatabaseService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncUserTenantMap extends Command
{
    protected $signature = 'tenants:sync-user-map';
    protected $description = 'Sync all active tenant users (email & username) into master user_tenant_map table';

    public function handle(): int
    {
        DB::setDefaultConnection('mysql');
        $tenants = Tenant::all();
        $total = 0;

        foreach ($tenants as $tenant) {
            try {
                if (!TenantDatabaseService::connectionExists($tenant->id)) {
                    TenantDatabaseService::createConnection($tenant);
                }
                TenantDatabaseService::setDefaultConnection($tenant->id);

                $users = DB::table('users')->get(['id', 'email', 'username']);
                $now = now();

                DB::setDefaultConnection('mysql');
                foreach ($users as $u) {
                    DB::connection('mysql')->table('user_tenant_map')->updateOrInsert(
                        ['tenant_id' => $tenant->id, 'user_id' => $u->id],
                        [
                            'email' => $u->email,
                            'username' => $u->username,
                            'updated_at' => $now,
                            'created_at' => $now,
                        ]
                    );
                    $total++;
                }
                $this->info("Synced tenant {$tenant->id} ({$users->count()} users)");
            } catch (\Throwable $e) {
                $this->warn("Skipped tenant {$tenant->id}: {$e->getMessage()}");
            }
        }

        $this->info("Done. Total users synced: {$total}");
        return self::SUCCESS;
    }
}
