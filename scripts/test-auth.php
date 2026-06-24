<?php

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = App\Models\User::query()->where('role', 1)->where('active', true)->first();
if (! $user) {
    $user = App\Models\User::query()->where('active', true)->whereNull('type')->first();
}
echo "Testing user: {$user->email}\n";
echo "Authlogic verify (empty): ".(App\Auth\Support\AuthlogicHasher::verify('test', $user->password_salt, $user->crypted_password) ? 'match' : 'no match')."\n";

$provider = new App\Auth\InecodUserProvider(App\Models\User::class);
$found = $provider->retrieveByCredentials(['email' => $user->email]);
echo "Provider found: ".($found ? 'yes' : 'no')."\n";
