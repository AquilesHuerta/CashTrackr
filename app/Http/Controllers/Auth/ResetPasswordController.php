<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ResetPasswordRequest;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    public function index(string $token, Request $request)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email
        ]);
    }
    public function store(ResetPasswordRequest $request)
    {
        $data = $request->validate();
        $status = Password::reset($data, function ($user, $password) {
            $user->password = Hash::make($password);
            $user->save();
        });

        if ($status == Password::PASSWORD_RESET) {
            return redirect()
            ->route('login')
            ->with('success','Actualizado');
        }
        return back()->withErrors([
            'token'=>'el elncae esta expirado'
        ]);
    }
}
