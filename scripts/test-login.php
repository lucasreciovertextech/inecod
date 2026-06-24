<?php

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$ok = Illuminate\Support\Facades\Auth::attempt([
    'email' => 'admin@backing-online.com',
    'password' => 'admin123',
]);

echo $ok ? "LOGIN OK\n" : "LOGIN FAILED\n";

if ($ok) {
    $user = Illuminate\Support\Facades\Auth::user();
    echo "User: {$user->email}, role: {$user->role?->value}, admin: ".($user->isAdmin() ? 'yes' : 'no')."\n";
}
