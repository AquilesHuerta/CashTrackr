<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\SingInRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index(){
        return view('auth.login');
    }
    public function store(SingInRequest $request){
            $data = $request->validated();
            if(!Auth::attempt($data)){
                return back()->with('error','credenciales incorrectas');
            }
            return redirect()->route('dashboard');
    }
}
