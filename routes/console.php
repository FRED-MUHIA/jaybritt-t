<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\User;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:reset {email}', function (string $email) {
    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Enter a valid administrator email address.');

        return 1;
    }

    $password = getenv('APP_ADMIN_PASSWORD');

    if (! is_string($password) || strlen($password) < 12) {
        $this->error('Set APP_ADMIN_PASSWORD to a new password with at least 12 characters, then run this command again.');

        return 1;
    }

    $user = User::firstOrNew(['email' => $email]);
    $user->name ??= 'JAYBRITT SAFARIS Admin';
    $user->password = $password;
    $user->is_admin = true;
    $user->save();

    $this->info("Administrator account is ready for {$email}.");

    return 0;
})->purpose('Create or reset an administrator account using APP_ADMIN_PASSWORD');
