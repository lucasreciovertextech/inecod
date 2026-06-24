<?php

declare(strict_types=1);

namespace App\Auth;

use App\Auth\Support\AuthlogicHasher;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;

final class InecodUserProvider implements UserProvider
{
    public function __construct(
        protected string $model
    ) {}

    public function retrieveById($identifier): ?Authenticatable
    {
        return $this->createModel()->newQuery()->find($identifier);
    }

    public function retrieveByToken($identifier, #[\SensitiveParameter] $token): ?Authenticatable
    {
        return null;
    }

    public function updateRememberToken(Authenticatable $user, #[\SensitiveParameter] $token): void
    {
        //
    }

    public function retrieveByCredentials(#[\SensitiveParameter] array $credentials): ?Authenticatable
    {
        $email = $credentials['email'] ?? null;

        if ($email === null || $email === '') {
            return null;
        }

        return $this->createModel()->newQuery()
            ->where('email', $email)
            ->where('active', true)
            ->whereNull('deactivated_at')
            ->first();
    }

    public function validateCredentials(Authenticatable $user, #[\SensitiveParameter] array $credentials): bool
    {
        $plain = $credentials['password'] ?? '';

        if ($plain === '') {
            return false;
        }

        return AuthlogicHasher::verify(
            $plain,
            (string) $user->getAuthPasswordSalt(),
            (string) $user->getAuthPassword()
        );
    }

    public function rehashPasswordIfRequired(Authenticatable $user, #[\SensitiveParameter] array $credentials, bool $force = false): void
    {
        //
    }

    protected function createModel(): Authenticatable
    {
        $class = $this->model;

        return new $class;
    }
}
