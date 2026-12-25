<?php

namespace App\Services;

use App\Mail\VerificationCodeMail;
use App\Models\EmailVerificationCode;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;


class EmailVerificationService
{
    /**
     * Create a new class instance.
     */

    public function sendCode(User $user): void
    {
        $plainCode = $this->issueCode($user);

        Mail::to($user->email)
            ->send(new VerificationCodeMail($user, $plainCode));
    }

    public function issueCode(User $user): string
    {
        return DB::transaction(function () use ($user): string {
            EmailVerificationCode::query()
                ->where('user_id', $user->getKey())
                ->whereNull('used_at')
                ->update(['used_at' => now()]);

            $plainCode = str_pad(
                (string)random_int(0, 999999),
                6,
                '0',
                STR_PAD_LEFT
            );

            EmailVerificationCode::query()->create([
                'user_id' => $user->getKey(),
                'code_hash' => Hash::make($plainCode),
                'expires_at' => now()->addMinutes(10),
                'attempts' => 0,
            ]);

            return $plainCode;
        });
    }

    public function verifyCode(User $user, string $plainCode): void
    {
        if ($user->hasVerifiedEmail()) {
            return;
        }

        $verificationCode = EmailVerificationCode::query()
            ->where('user_id', $user->getKey())
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (
            $verificationCode === null ||
            $verificationCode->expires_at->isPast()
        ) {
            throw ValidationException::withMessages([
                'code' => 'This verification code has expired. Request a new code.',
            ]);
        }

        if ($verificationCode->attempts >= 5) {
            throw ValidationException::withMessages([
                'code' => 'Too many attempts. Request a new verification code.',
            ]);
        }

        $verificationCode->increment('attempts');

        if (!Hash::check($plainCode, $verificationCode->code_hash)) {
            throw ValidationException::withMessages([
                'code' => 'The verification code is incorrect.',
            ]);
        }

        $verificationCode->forceFill([
            'used_at' => now(),
        ])->save();

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }
    }
}
