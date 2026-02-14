<?php

require 'vendor/autoload.php';
require 'bootstrap/app.php';

$app = new Illuminate\Foundation\Application(__DIR__);

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$users = \App\Models\User::whereIn('email', ['admin@test.com', 'manager@test.com', 'user@test.com'])->get();

foreach ($users as $user) {
    $token = $user->createToken('API Token')->plainTextToken;
    echo "{$user->email}: $token\n";
}
