<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Tenant;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Admin::factory()->create([
            'name' => 'Test Admin',
            'email' => 'admin@example.com',
            'password' => 'ABCD-efgh-1234',
        ]);

        $this->seedTenants();
    }

    
    public function seedTenants() {

        $tenants = [
            [
                'name' => 'Test Tenant 1',
                'database_name' => 'tenant_test1',
                'domain' => 'test1-tms.test',
                'subdomain' => 'test1',
            ],
            [
                'name' => 'Test Tenant 2',
                'database_name' => 'tenant_test2',
                'domain' => 'test2-tms.test',
                'subdomain' => 'test2',
            ],
        ];

        foreach ($tenants as $data) {
            $tenant = Tenant::create([
                'tenancy_db_name' => $data['database_name'],
            ]);

            $tenant->domains()->create([
                'domain' => $data['domain'],
            ]);

            $tenant->domains()->create([
                'domain' => $data['subdomain'],
            ]);
        }
    }

}
