<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

trait ThrottlesLogins
{
    abstract protected function throttleScope(): string;

    abstract protected function throttleField(): string;

    protected function maxAttempts(): int
    {
        return max(1, (int) config('inecod.login.max_attempts', 5));
    }

    protected function decaySeconds(): int
    {
        return max(1, (int) config('inecod.login.decay_seconds', 60));
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), $this->maxAttempts())) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            $this->throttleField() => [
                $this->throttleLockoutMessage($seconds),
            ],
        ]);
    }

    public function hitRateLimiter(): void
    {
        RateLimiter::hit($this->throttleKey(), $this->decaySeconds());
    }

    public function clearRateLimiter(): void
    {
        RateLimiter::clear($this->throttleKey());
    }

    protected function throttleKey(): string
    {
        $login = Str::lower(trim((string) $this->input($this->throttleField(), '')));

        return $this->throttleScope().'|'.$this->ip().'|'.$login;
    }

    protected function throttleLockoutMessage(int $seconds): string
    {
        if ($seconds < 60) {
            return "Demasiados intentos fallidos. Probá de nuevo en {$seconds} segundos.";
        }

        $minutes = (int) ceil($seconds / 60);

        return $minutes === 1
            ? 'Demasiados intentos fallidos. Probá de nuevo en 1 minuto.'
            : "Demasiados intentos fallidos. Probá de nuevo en {$minutes} minutos.";
    }
}
