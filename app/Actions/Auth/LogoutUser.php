<?php

namespace App\Actions\Auth;

use Illuminate\Http\Request;
use Lorisleiva\Actions\Concerns\AsAction;

class LogoutUser
{
    use AsAction;

    public function handle($user): void
    {
        $user->currentAccessToken()->delete();
    }

    public function asController(Request $request)
    {
        $this->handle($request->user());

        return response()->json(['message' => 'Logged out successfully']);
    }
}
