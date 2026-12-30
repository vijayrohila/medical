<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('pharmacy:admin {email}', function (string $email) {
    $password = $this->secret('Password (at least 10 characters)');
    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen((string) $password) < 10) {
        $this->error('Need a valid email and a password of at least 10 characters.');

        return 1;
    }
    \App\Models\User::updateOrCreate(['email' => $email], ['name' => 'Admin', 'password' => $password]);
    $this->info("Admin $email is ready.");
})->purpose('Create or reset an admin login');
