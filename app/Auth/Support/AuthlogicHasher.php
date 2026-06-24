<?php

declare(strict_types=1);

namespace App\Auth\Support;

final class AuthlogicHasher
{
    private const STRETCHES = 20;

    /**
     * Authlogic::CryptoProviders::Sha512 — concatena password+salt y aplica SHA-512 20 veces.
     */
    public static function verify(string $plain, string $salt, string $crypted): bool
    {
        return hash_equals($crypted, self::encrypt($plain, $salt));
    }

    public static function encrypt(string $password, string $salt): string
    {
        $digest = $password.$salt;

        for ($i = 0; $i < self::STRETCHES; $i++) {
            $digest = hash('sha512', $digest);
        }

        return $digest;
    }
}
