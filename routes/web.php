<?php

use Illuminate\Support\Facades\Route;

Route::get('/debug-host', function () {
    return [
        'host' => request()->getHost(),
        'domains_in_db' => App\Models\TenantDomain::pluck('domain'),
    ];
});

foreach (config('tenancy.central_domains') as $domain) {
    Route::domain($domain)->group(function () {
        Route::get('/', function () {
            return view('welcome');
        });
    });
}
