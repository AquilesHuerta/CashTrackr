<?php

use App\Models\Budget;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);
test('allows the owner to view the edit budget form', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $budget=Budget::factory()->for($user)->create([
        'name'=>'Vacaciones en Acapulco',
        'amount'=>'45000',
        'type'=>'goal'
    ]);
    $response=$this->actingAS($user)->get(route('budgets.edit',$budget));
    $response->assertOK();
    $response->assertSee('Vacaciones en Acapulco');
});

test('does not allow guests to view the edit budget form', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $budget=Budget::factory()->for($user)->create();
    $response=$this->get(route('budgets.edit',$budget));
    $response->assertRedirect(route('login'));
});

test('does not allow other users to view the edit budget form', function () {
    $owner = User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $OtherUser=User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $budget=Budget::factory()->for($owner)->create();
    $response=actingAs($OtherUser)->get(route('budgets.edit',$budget));
    $response->assertForbidden();
    $response->assertStatus(403);
    $response->assertSee('denegado');
});