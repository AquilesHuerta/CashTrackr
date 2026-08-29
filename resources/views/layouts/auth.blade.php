@extends('layouts.base')
@section('contents')
<main class="max-w-2xl mt-10 mx-auto p-10 shadow-lg">
    <h1 class="text-center text-4xl font-bold">@yield('titleform')</h1>
    @yield('auth-contents')
</main>
@endsection