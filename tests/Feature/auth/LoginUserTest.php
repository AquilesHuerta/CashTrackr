<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('shows the login screen',function(){
    $response=$this->get(route('login'));
    $response->assertOk();   
});
test('logs in the verified user successfully', function(){
    User::factory()->create([
        'email'=>'prueba@gmail.com',
        'password'=>bcrypt('1234'),
        'email_verified_at'=>now()
    ]);
    $response=$this->post(route('login.store'),[
        'email'=>'prueba@gmail.com',
        'password'=>'1234'
    ]);
    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();
});
test('does not log in with invalid credencials',function(){
    User::factory()->create([
        'email'=>'prueba@gmail.com',
        'password'=>bcrypt('1234'),
    ]);
    $response=$this->from(route('login'))->post(route('login.store'),[
        'email'=>'prueba@gmail.com',
        'password'=>'5678'
    ]);
    $response->assertRedirect(route('login'));
    $response->assertSessionHas('error','credenciales incorrectas');
    $this->assertGuest();
});
test('prevents unified user from accessing dashboard',function(){
    User::factory()->unverified()->create([
        'email'=>'prueba@gmail.com',
        'password'=>bcrypt('1234'),
    ]);
    $response=$this->post(route('login.store'),[
        'email'=>'prueba@gmail.com',
        'password'=>'1234'
    ]);
    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();
    $dashbordResponse=$this->get(route('dashboard'));
    $dashbordResponse->assertRedirect(route('verification.notice'));
});
test('does not allows access to dashbord if email is not verified',function(){
    $user=User::factory()->create([
        'email_verified_at'=> null
    ]);
    $response=$this->actingAs($user)->get(route('dashboard'));
    $response->assertRedirect(route('verification.notice'));
});
test('allows access to dashbord if email is verified',function(){
    $user=User::factory()->create([
        'email_verified_at'=> now()
    ]);
    $response=$this->actingAs($user)->get(route('dashboard'));
    $response->assertOK();
});
test('fails login if user  does not exist',function(){
    $response=$this->from(route('login'))->post(route('login.store'),[
        'email'=>'pruebaexist@gmail.com',
        'password'=>'5678'
    ]);
    $response->assertRedirect(route('login'));
    $response->assertSessionHasErrors([
       'email'=>'El valor seleccionado de email no es válido.' 
    ]);
    $this->assertGuest();
});