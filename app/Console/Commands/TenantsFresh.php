<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Tenant;

class TenantsFresh extends Command
{
    protected $signature = 'tenants:fresh
        {--database= : The database connection to use}
        {--force : Force the operation to run when in production}
        {--path=* : The path(s) of migrations to be executed}
        {--realpath : Indicate any provided migration file paths are pre-resolved absolute paths}
        {--schema-path= : The path to a schema dump file to load}
        {--drop-views : Drop all views before resetting the database}
        {--drop-types : Drop all custom types before resetting the database}
        {--seed : Indicates if the seed task should be re-run}
        {--seeder= : The class name of the root seeder}';

    protected $description = 'Delete all tenants and their databases, then fresh migrate central DB';

    public function handle()
    {
        $this->info('Deleting all tenants and their databases...');

        Tenant::all()->each(function ($tenant) {
            $database = $tenant->getDatabaseName();

            // Drop the tenant database
            DB::statement("DROP DATABASE IF EXISTS `$database`");
            $this->info("Dropped database: $database");

            // Delete tenant record
            $tenant->delete();
        });

        $this->info('All tenants deleted.');

        $this->info('Migrating central database fresh...');

        // Build the options array for migrate:fresh
        $options = [];

        foreach ($this->options() as $key => $value) {
            // Only pass non-null options
            if ($value !== null) {
                $options["--$key"] = $value;
            }
        }

        $this->call('migrate:fresh', $options);

        $this->info('Central database migrated.');

        // Optional: re-create default tenants here
        // Tenant::create(['id' => 'tenant1', 'domain' => 'tenant1.local']);

        $this->info('Done!');
    }
}
