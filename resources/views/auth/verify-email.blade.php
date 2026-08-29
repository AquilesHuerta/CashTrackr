@extends("layouts.auth")
@section("title")
    confirma tu cuenta
@endsection
@section("auth-contents")
    <p class="mt-5 text-lg">se creo tu cuenta revisa tu correo electronico para confirmar tu cuenta</p>
    <form method="POST" action="{{ route('verification.send') }}">
        <input 
        type="submit" 
        class="bg-amber-500 text-center mt-5 px-5 py-2 uppercase font-bold cursor-pointer"
        value="reenviar correo de verificacion"/> 
    </form>
@endsection
