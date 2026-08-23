<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;

trait HandlesOtp
{
    protected function generateOtp(): string
    {
        return (string) rand(100000, 999999);
    }

    protected function storeOtp(string $phone, string $prefix, string $otp, int $minutes = 5): void
    {
        Cache::put($prefix . ':' . $phone, $otp, now()->addMinutes($minutes));
    }

    protected function getOtp(string $phone, string $prefix): ?string
    {
        return Cache::get($prefix . ':' . $phone);
    }

    protected function clearOtp(string $phone, string $prefix): void
    {
        Cache::forget($prefix . ':' . $phone);
    }

    protected function otpMatches(string $phone, string $otp, string $prefix): bool
    {
        $storedOtp = $this->getOtp($phone, $prefix);

        if (!$storedOtp) {
            return false;
        }

        return (string) $storedOtp === (string) $otp;
    }
}