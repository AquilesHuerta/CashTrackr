<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Budget;
use App\Models\User;
uses(RefreshDatabase::class);
test('allows the owner to update a budget', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $budget=Budget::factory()->for($user)->create([
        'name'=>'laptop thinkpad',
        'amount'=>'15000',
        'type'=>'goal',
    ]);
    $response=$this->actingAs($user)->put(route('budgets.update',$budget),[
        'name'=>'cpu completo',
        'amount'=>'17000',
        'type'=>'goal',
    ]);
    $response->assertRedirect(route('budgets.show',$budget));
    $response->assertSessionHas('success','Presupuestos actualizado correctamente');
    $this->assertDatabaseHas('budgets',[
        'id'=>$budget->id,
       'name'=>'cpu completo',
        'amount'=>'17000',
        'type'=>'goal',
        'user_id'=>$user->id

    ]);
});

test('validates required fields when updating a budget', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $budget = Budget::factory()->for($user)->create();
    $response=$this->actingAs($user)->from(route('budgets.edit',$budget))->put(route('budgets.update',$budget),[
        'name'=>'',
        'amount'=>'',
        'type'=>'',
    ]);
    $response->assertRedirect(route('budgets.edit',$budget));
    $response->assertSessionHasErrors([
        'name',
        'amount',
        'type'
    ]);


});

test('validates amount must be greater than zero when updating a budget', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $budget = Budget::factory()->for($user)->create();
        $response=$this->actingAs($user)->from(route('budgets.edit',$budget))->put(route('budgets.update',$budget),[
        'name'=>'tienda',
        'amount'=>'0',
        'type'=>'goal',
    ]);
    $response->assertRedirect(route('budgets.edit',$budget));
    $response->assertSessionHasErrors(['amount']);


});

test('validates type must be valid when updating a budget', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $budget = Budget::factory()->for($user)->create();
        $response=$this->actingAs($user)->from(route('budgets.edit',$budget))->put(route('budgets.update',$budget),[
        'name'=>'tienda',
        'amount'=>1000,
        'type'=>'not_valid'
    ]);
    $response->assertRedirect(route('budgets.edit',$budget));
    $response->assertSessionHasErrors(['type']);
});

test('does not allow guests to update budgets', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $budget = Budget::factory()->for($user)->create();
    $response=$this->put(route('budgets.update',$budget),[
        'name'=>'tienda',
        'amount'=>1000,
        'type'=>'goal'
    ]);
    $response->assertRedirect(route('login'));
});

test('does not allow other users to update budgets', function () {
    $owner = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $otherUser = User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $budget=Budget::factory()->for($owner)->create([
        'name'=>'ahorro de su vida'
    ]);
    $response=$this->actingAs($otherUser)->put(route('budgets.update',$budget),[
        'name'=>'no hay presupuesto',
        'amount'=>100000,
        'type'=>'goal'
    ]);
    $response->assertForbidden();
    $this->assertDatabaseHas('budgets',[
        'id'=>$budget->id,
        'name'=>'ahorro de su vida'
    ]);

    
});