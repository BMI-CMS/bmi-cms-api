<?php

namespace App\Services;

use App\Constants\Login;
use App\Models\User;
use Carbon\Carbon;
use App\Services\Integration\HmacClientService;
use App\Enums\Integration\IntegrationSystem;

class AuthService
{

    public function __construct(
        protected HmacClientService $hmacClientService
    ) {}

    public function login(array $credentials)
    {
        $endpoint = config('integrations.events.lucas.LOGIN');

        $result =  $this->hmacClientService->send(IntegrationSystem::LUCAS, $endpoint['method'], $endpoint['endpoint'], $credentials);

        if (!$result->successful()) {
            $errorCode = $result->json('code');
            if ($errorCode === "INVALID_CREDENTIALS") {
                $user = User::where('username', $credentials['username'])->first();
                if ($user && $user->phone_imei === $credentials['phone_imei']) {
                    $user->failed_login_attempts++;

                    if ($user->failed_login_attempts >= Login::ATTEMPTS_BEFORE_LOCK) {
                        $user->is_permanently_locked = true;
                        $user->locked_until = null;
                        $user->save();

                        return [
                            'success' => false,
                            'message' => 'Your account has been permanently locked. Please contact your administrator.',
                            'code' => 423,
                        ];
                    }

                    if ($user->failed_login_attempts == Login::ATTEMPTS_BEFORE_FREEZE) {
                        $user->locked_until = now()->addMinutes(Login::FREEZE_MINUTES);
                        $user->save();

                        return [
                            'success' => false,
                            'message' => 'Account temporarily locked. Please try again after 15 minutes',
                            'code' => 423,
                        ];
                    }

                    $user->save();
                }
            }

            return [
                'success' => false,
                'message' => $result->json('message') ?? 'Authentication failed.',
                'code' => $result->status(),
            ];
        }

        $data = $result->json('data');

        $user = User::where('username', $data['username'])->first();

        if ($user && $data['updated_at'] > $user->updated_at) {
            $user->update([
                'username' => $data['username'],
                'phone_imei' => $credentials['phone_imei'],
                'full_name' => $data['full_name'],
                'permissions' => $data['permissions'],
            ]);
        } else if (!$user) {
            $user = User::create([
                'username' => $data['username'],
                'phone_imei' => $credentials['phone_imei'],
                'full_name' => $data['full_name'],
                'permissions' => $data['permissions'],
            ]);
        }

        if ($user && $user->locked_until && now()->lt($user->locked_until)) {
            $datetime = Carbon::parse($user->locked_until);
            $currentDate = now();
            $different  = $currentDate->diff($datetime)->i;

            return [
                'success' => false,
                'message' => "Account temporarily locked. Please try again after $different minutes",
                'code' => 423,
            ];
        }

        if ($user && $user->locked_until && now()->gte($user->locked_until)) {
            $user->locked_until = null;
            $user->save();
        }

        if (empty($user->phone_imei) || $user->phone_imei !== $credentials['phone_imei']) {
            $user->is_permanently_locked = true;
            $user->locked_until = null;
            $user->save();

            // Auth::logout();

            return [
                'success' => false,
                'message' => 'Device not recognized. Please contact your supervisor.',
                'code' => 403,
            ];
        }

        $user->failed_login_attempts = 0;
        $user->locked_until = null;
        $user->save();

        $user->tokens()->delete();

        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'success' => true,
            'data' => [
                'token' => $token,
                'user' => $data,
            ],
        ];
    }

    public function logout(User $user): void
    {
        /** @var \Laravel\Sanctum\HasApiTokens $user */
        $user->currentAccessToken()?->delete();
    }
}
