<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\EmailVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VerifyEmailCodeController extends Controller
{
    public function __construct(
        private EmailVerificationService $emailVerificationService,
    )
    {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        /** @var User $user */
        $user = $request->user();

        $this->emailVerificationService->verifyCode(
            $user,
            $validated['code'],
        );

        return response()->json([
            'message' => 'Email verified successfully.',
            'user' => $user->fresh(),
        ]);
    }
}
