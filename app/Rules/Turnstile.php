<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class Turnstile implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $secret = config('services.turnstile.secret_key');

        // Skip remote verification when secret key is not configured (e.g., local setup or tests)
        if (blank($secret)) {
            return;
        }

        if (blank($value)) {
            $fail('Please complete the Cloudflare Turnstile security check.');

            return;
        }

        $response = Http::asForm()
            ->timeout(8)
            ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => $secret,
                'response' => (string) $value,
                'remoteip' => request()->ip(),
            ]);

        if (! $response->successful() || ! $response->json('success')) {
            $fail('Cloudflare Turnstile verification failed. Please try again.');
        }
    }
}
