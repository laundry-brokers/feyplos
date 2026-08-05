<?php

namespace App\Actions\Fortify;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Http\Request;

class CustomLoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        if ($user->hasRole('cliente')) {
            return redirect('/');
        }

        if ($user->hasRole('administrador')) {
            return redirect('/home');
        }

        return redirect('/home');
    }
}
