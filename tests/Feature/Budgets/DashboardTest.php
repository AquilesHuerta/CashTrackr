<?php

use App\Models\Budget;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);
test('shows empty stat when the user has no budgets ',function(){
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk();
    $response->assertSee('Comienza creando uno');
    $response->assertSee('No Hay Presupuestos.');

});

test('only show the autenticated user budgets',function(){
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $user1 = User::factory()->create([
        'email_verified_at' => now(),
    ]);
    Budget::factory()->for($user)->create([
        'name'=>'Mi presupuesto'
    ]);
    Budget::factory()->for($user1)->create([
        'name'=>'Otro Presupuesto'
    ]);
    $response=$this->actingAs($user)->get(route('dashboard'));
    $response->assertOK();
    $response->assertSee('Mi presupuesto');
    $response->assertDontSee('Otro Presupuesto');

}
);