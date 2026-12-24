<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\EmailVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{

    public function __construct(
        private EmailVerificationService $emailVerificationService,
    )
    {

    }

    /**
     * Send a new email verification notification.
     */
    public function store(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->email_verified_at !== null) {
            return response()->json([
                'message' => 'Email is already verified.',
            ], 409);
        }

        $this->emailVerificationService->sendCode($user);

        return response()->json([
            'status' => 'verification-code-sent',
        ]);
    }
}
