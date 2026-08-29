<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\SingupRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller{
    public function index(){
        return view('auth.register');
    }
    public function store(SingupRequest $request){
        $data=$request->validated();//obtine todo los datos ya validados y lo gurada en un $data
        $user=User::create($data);//aqui pasmaos los datos validados y lo madamos al metodo create para crear sql y luego devuelve los datos recien creado y los garda
        event(new Registered($user));//es una funcion para email o gmail
        Auth::Login($user);//Inicia sesión automáticamente con el usuario recién creado. Laravel guarda el id del usuario en la sesión.
        return redirect()->route('verification.notice');//redirije al usuario al route mas su enlsae
    }
}