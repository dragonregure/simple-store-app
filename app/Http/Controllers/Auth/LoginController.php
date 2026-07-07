<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\AuthTokenResource;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Handle the incoming login request.
     */
    public function __invoke(LoginRequest $request): AuthTokenResource
    {
        $credentials = $request->validated();

        $user = User::query()
            ->where('email', $credentials['email'])
            ->first();

        /**
         * Check if the user exists and if the provided password matches the hashed password in the database.
         * If either condition fails, throw a validation exception with an appropriate error message.
         */
        if ($user === null || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $plainToken = Str::random(64);

        $user->apiTokens()->create([
            'token' => hash('sha256', $plainToken),
        ]);

        return new AuthTokenResource([
            'access_token' => $plainToken,
            'user' => $user,
        ]);
    }
}
