<?php

namespace App\Http\Controllers\Auth;

use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Controllers\Controller; 
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function index(){
        return view('auth.forgot-password');
    }
    public function store(ForgotPasswordRequest $request){
        Password::sendResetLink([
            'email'=>$request->email

        ]);
        return back()->with('success','Se envio cositas');

    }
}
