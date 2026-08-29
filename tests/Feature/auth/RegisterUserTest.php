<?php

use App\Models\User;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use App\Notifications\verifymail;
use Illuminate\Support\Facades\URL;

uses(RefreshDatabase::class);
test('shows the registration screen', function () {
    $response = $this->get(route('register'));//obtenemos a la pagian de la ruta del nombre register
    $response->assertOK();//si la pagina existe
    $response->assertStatus(200);//si la pagina devuelve 200 existe
    $response->assertSee('Crear Cuenta');//si contiene el texto Crear Cuenta 
    $response->assertSeeInOrder([       
        'Crear Cuenta',
        'Registrarme'
    ]); //siexisten esos dos textos y en forma ordenada
});

test(
    'registers a new user unverified and dispatches the registered event', 
    function(){
        Event::fake();//simulacion de email (eventos)
        $response=$this->post(route('register.store'),[
            'name'=>'prueba',
            'email'=>'prueba@gmail.com',
            'password'=>'prueba123',
            'password_confirmation'=>'prueba123',
        ]);//enviar datos (post) al metodo register.store
        $response->assertRedirect(route('verification.notice'));//verificamos que la pagina si dedirije
        $user=User::where('email','prueba@gmail.com')->first();//obtenie datos del bases de datos y lo guardamos
        expect($user)->not->toBeNull();//verificamos los datos si no son nulos y si se guardaron 
        expect($user->name)->toBe('prueba');//verificamos si el nombre existe
        expect($user->email)->toBe('prueba@gmail.com');//verificamos si el gmail existe
        expect($user->hasVerifiedEmail())->toBeFalse();//si el correo del usuario ya fue verificado o no
        Event::assertDispatched(Registered::class);//verif ica si la clase registered se ejecuto durante el proceso
    }
);
test(
    'should validate required fields when the request body is empty',
    function () {

        $response = $this->post(route('register.store'), []);

        $response->assertSessionHasErrors([
            'name',
            'email',
            'password',
        ]);

        $response->assertSessionHasErrors([
            'name' => 'El campo es obligatorio',
            'email' => 'El campo es obligatorio',
            'password' => 'El campo es obligatorio',
        ]);
    }
);

test(
    'prevents duplicate email addres',
    function(){
        User::factory()->create([
            'email'=>'prueba@gmail.com'
        ]);
         $response=$this->post(route('register.store'),[
            'name'=>'prueba',
            'email'=>'prueba@gmail.com',
            'password'=>'prueba123',
            'password_confirmation'=>'prueba123']);        
            $response->assertRedirect();
            $response->assertSessionHasErrors([
                'email'=>'correo invalido use otro'
            ]);
    }
);
test('send the verification email notification after registration',function(){
    Notification::fake();//simulacion de email (eventos)
    $response=$this->post(route('register.store'),[
        'name'=>'prueba',
        'email'=>'prueba@gmail.com',
        'password'=>'prueba123',
        'password_confirmation'=>'prueba123',
    ]);//enviar datos (post) al metodo register.store
    $user=User::where('email','prueba@gmail.com')->first();//obtenie datos del bases de datos y lo guardamos
    Notification::assertSentTo($user,verifymail::class);
    }

);

test('verifies the user email from a signed verification link',
    function(){
        $user=User::factory()->unverified()->create();    
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
                now()->addMinutes(30),
            [
                'id' => $user->id,
                'hash' => sha1($user->email),
            ]
        );
        $response=$this->actingAs($user)->get($verificationUrl);
        $response->assertRedirect(route('dashboard'));
  
        
        expect($user->hasVerifiedEmail())->toBeTrue();
    }
);
test('does not allow an unverified user to access the dashboard', function () {
    $user = User::factory()->unverified()->create();

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertRedirect(route('verification.notice'));
});

test('allows a verified user to access the dashboard', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk();
});