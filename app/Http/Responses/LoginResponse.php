<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        if ($request->wantsJson()) {
            return response()->json(['two_factor' => false]);
        }

        $home = auth()->user()?->isAdmin()
            ? route('admin.records')
            : route('appointment.create');

        return redirect()->intended($home);
    }
}
