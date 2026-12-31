<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Creates the admin from ADMIN_EMAIL / ADMIN_PASSWORD on first start.
Artisan::command('app:ensure-admin', function () {
    $email = getenv('ADMIN_EMAIL');
    $password = getenv('ADMIN_PASSWORD');
    if (! $email || ! $password) {
        return;
    }
    $user = \App\Models\User::firstOrCreate(['email' => $email], ['name' => 'Admin', 'password' => $password]);
    $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
    $user->assignRole($role);
});
