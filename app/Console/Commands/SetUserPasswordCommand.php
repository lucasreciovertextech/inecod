<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Auth\Support\AuthlogicHasher;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

final class SetUserPasswordCommand extends Command
{
    protected $signature = 'inecod:set-password {email} {password}';

    protected $description = 'Establece la contraseña de un usuario staff (formato Authlogic)';

    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Usuario no encontrado.');

            return self::FAILURE;
        }

        $salt = Str::random(20);
        $user->forceFill([
            'password_salt' => $salt,
            'crypted_password' => AuthlogicHasher::encrypt($this->argument('password'), $salt),
            'active' => true,
            'deactivated_at' => null,
        ])->save();

        $this->info("Contraseña actualizada para {$user->email}");

        return self::SUCCESS;
    }
}
