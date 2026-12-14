<?php

namespace App\Services;

use App\Models\Consumer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ConsumerAuthService
{
    /**
     * Authenticate a consumer by email and password and issue a Sanctum token.
     *
     * @throws ValidationException
     */
    public function login(string $email, string $password): array
    {
        $normalizedEmail = strtolower(trim($email));
        $consumer = Consumer::whereRaw('LOWER(TRIM(consumer_email)) = ?', [$normalizedEmail])->first();

        if (! $consumer || ! $this->passwordMatches($password, (string) $consumer->consumer_password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid email or password.'],
            ]);
        }

        $token = $consumer->createToken('vilab-shop-spa')->plainTextToken;

        return [
            'token' => $token,
            'user'  => $this->formatConsumer($consumer),
        ];
    }

    /**
     * Register a new consumer account and issue a Sanctum token.
     *
     * @throws ValidationException
     */
    public function register(array $data): array
    {
        $email = strtolower(trim((string) $data['email']));

        if (Consumer::whereRaw('LOWER(TRIM(consumer_email)) = ?', [$email])->exists()) {
            throw ValidationException::withMessages([
                'email' => ['An account with this email is already registered.'],
            ]);
        }

        $now     = (string) time();
        $address = trim((string) ($data['address'] ?? ''));

        $consumer = Consumer::create([
            'consumer_name'             => trim((string) $data['name']),
            'consumer_email'            => $email,
            'consumer_phone_no'         => trim((string) $data['phone']),
            'consumer_address'          => $address,
            'consumer_shipping_address' => $address,
            'consumer_zipcode'          => trim((string) ($data['zipcode'] ?? '')),
            'consumer_password'         => Hash::make((string) $data['password']),
            'consumer_status'           => 0,
            'consumer_createdAt'        => $now,
            'consumer_updatedAt'        => $now,
        ]);

        $token = $consumer->createToken('vilab-shop-spa')->plainTextToken;

        return [
            'token' => $token,
            'user'  => $this->formatConsumer($consumer),
        ];
    }

    /**
     * Update authenticated consumer profile details.
     */
    public function updateProfile(Consumer $consumer, array $data): array
    {
        $consumer->update([
            'consumer_name'             => trim((string) ($data['name'] ?? $consumer->consumer_name)),
            'consumer_phone_no'         => trim((string) ($data['phone'] ?? $consumer->consumer_phone_no)),
            'consumer_address'          => trim((string) ($data['address'] ?? $consumer->consumer_address)),
            'consumer_shipping_address' => trim((string) ($data['address'] ?? $consumer->consumer_shipping_address)),
            'consumer_zipcode'          => trim((string) ($data['zipcode'] ?? $consumer->consumer_zipcode)),
            'consumer_updatedAt'        => (string) time(),
        ]);

        return $this->formatConsumer($consumer->fresh());
    }

    /**
     * Revoke the current access token.
     */
    public function logout(?Consumer $consumer): void
    {
        $consumer?->currentAccessToken()?->delete();
    }

    /**
     * Exchange a verified ViLab Auth API Bearer token for a Shop Consumer Sanctum token.
     *
     * @throws ValidationException
     */
    public function exchangeFromViLabToken(string $vilabBearerToken): array
    {
        $authBase = rtrim((string) config('services.vilab_auth.url', 'http://127.0.0.1:8000'), '/');

        try {
            $resp = Http::withToken($vilabBearerToken)
                ->acceptJson()
                ->timeout(8)
                ->get("{$authBase}/api/v1/auth/me");
        } catch (\Throwable $e) {
            throw ValidationException::withMessages([
                'token' => ['Unable to reach ViLab authentication service: ' . $e->getMessage()],
            ]);
        }

        if (! $resp->successful()) {
            throw ValidationException::withMessages([
                'token' => ['Invalid or expired ViLab authentication token.'],
            ]);
        }

        $remoteUser = $resp->json('user') ?? [];
        $email      = strtolower(trim((string) ($remoteUser['email'] ?? '')));

        if ($email === '') {
            throw ValidationException::withMessages([
                'token' => ['ViLab user profile did not include an email address.'],
            ]);
        }

        $now      = (string) time();
        $consumer = Consumer::whereRaw('LOWER(TRIM(consumer_email)) = ?', [$email])->first();

        if (! $consumer) {
            $consumer = Consumer::create([
                'consumer_name'             => trim((string) ($remoteUser['name'] ?? 'ViLab Customer')),
                'consumer_email'            => $email,
                'consumer_phone_no'         => trim((string) ($remoteUser['phone'] ?? '')),
                'consumer_address'          => trim((string) ($remoteUser['address'] ?? '')),
                'consumer_shipping_address' => trim((string) ($remoteUser['address'] ?? '')),
                'consumer_zipcode'          => '',
                'consumer_password'         => Hash::make(Str::random(32)),
                'consumer_status'           => 0,
                'consumer_createdAt'        => $now,
                'consumer_updatedAt'        => $now,
            ]);
        } else {
            $consumer->update([
                'consumer_name'      => trim((string) ($remoteUser['name'] ?? $consumer->consumer_name)),
                'consumer_phone_no'  => trim((string) ($remoteUser['phone'] ?? $consumer->consumer_phone_no)),
                'consumer_updatedAt' => $now,
            ]);
        }

        $shopToken = $consumer->createToken('vilab-shop-spa')->plainTextToken;

        return [
            'token' => $shopToken,
            'user'  => $this->formatConsumer($consumer->fresh()),
        ];
    }

    /**
     * Format consumer model consistently for API / React responses.
     */
    public function formatConsumer(Consumer $consumer): array
    {
        return [
            'id'       => (int) $consumer->consumer_id,
            'userType' => 'consumer',
            'cartType' => 1,
            'name'     => (string) $consumer->consumer_name,
            'email'    => (string) $consumer->consumer_email,
            'phone'    => (string) ($consumer->consumer_phone_no ?? ''),
            'address'  => (string) ($consumer->consumer_shipping_address ?: $consumer->consumer_address ?: ''),
            'zipcode'  => (string) ($consumer->consumer_zipcode ?? ''),
        ];
    }

    protected function passwordMatches(string $plain, string $stored): bool
    {
        if ($stored === '') {
            return false;
        }

        if (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$2a$') || str_starts_with($stored, '$argon')) {
            return Hash::check($plain, $stored);
        }

        return hash_equals($stored, $plain);
    }
}
