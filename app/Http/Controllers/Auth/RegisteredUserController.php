<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\EmailVerificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

//use Illuminate\Auth\Events\Registered;

class RegisteredUserController extends Controller
{

    public function __construct(
        private EmailVerificationService $emailVerificationService,
    )
    {
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'avatarUrl' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'fullName' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'phoneNumber' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()]
        ]);

        $avatarPath = $request->file('avatarUrl')?->store('avatars', 'public');

        $user = User::create([
            'avatarUrl' => $avatarPath,
            'fullName' => $request->fullName,
            'email' => $request->email,
            'phoneNumber' => $request->phoneNumber,
            'password' => Hash::make($request->string('password')),
        ]);


//        $imageUrl = $user->avatarUrl ? Storage::disk('public')->url($user->avatarUrl) : null;
//        Storage::url($user->avatarUrl);

        $this->emailVerificationService->sendCode($user);
//        event(new Registered($user));

        Auth::login($user);

        return response()->json([
            'token' => $user->createToken('main')->plainTextToken,
            'user' => $user,
//            'user' => [
//                'id' => $user->id,
//                'avatarUrl' => $imageUrl,
//                'fullName' => $user->fullName,
//                'email' => $user->email,
//                'phoneNumber' => $user->phoneNumber,
//            ],
            'verification_required' => true,
        ], 201);
    }
}
