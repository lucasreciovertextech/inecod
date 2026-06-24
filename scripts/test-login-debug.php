<?php

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = App\Models\User::query()->where('email', 'admin@backing-online.com')->first();
echo "Found: ".($user ? 'yes' : 'no')."\n";
echo "Active: ".($user->active ? 'yes' : 'no')."\n";
echo "Salt: {$user->password_salt}\n";
echo "CP: ".substr($user->crypted_password, 0, 20)."...\n";

$hash = App\Auth\Support\AuthlogicHasher::encrypt('admin123', $user->password_salt);
echo "Computed match: ".(hash_equals($user->crypted_password, $hash) ? 'yes' : 'no')."\n";

$provider = new App\Auth\InecodUserProvider(App\Models\User::class);
$found = $provider->retrieveByCredentials(['email' => 'admin@backing-online.com', 'password' => 'admin123']);
echo "Retrieve: ".($found ? $found->email : 'null')."\n";
if ($found) {
    echo "Validate: ".($provider->validateCredentials($found, ['password' => 'admin123']) ? 'yes' : 'no')."\n";
}

echo "Auth driver: ".config('auth.guards.web.provider')."\n";
echo "Provider driver: ".config('auth.providers.users.driver')."\n";
