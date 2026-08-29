<?php
use App\Models\Budget;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
uses(RefreshDatabase::class);
test('validate required fields when creating a budget', function () {
    $user=User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $response=$this->actingAs($user)
    ->from(route('budgets.create'))->post(route('budgets.store'),[
        'name'=>'',
        'amount'=>'',
        'type'=>''
    ]);
    $response->assertRedirect(route('budgets.create'));
    $response->assertSessionHasErrors([
        'name',
        'amount',
        'type'
    ]);
});
test('does not allow guest to create  budget',function(){
    $response=$this->post(route('budgets.store',[
        'name'=>'Boda',
        'amount'=>'1000',
        'type'=>'goal'
    ]));
    $response->assertRedirect(route('login'));
}
);
test('assings the created budget to the authenticated user',function(){
    $user=User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $this->actingAs($user)->post(route('budgets.store'),[
        'name'=>'viaje al rio',
        'amount'=>1000,
        'type'=>'goal'
    ]);
    $this->assertDatabaseHas('budgets',[
        'name'=>'viaje al rio',
        'amount'=>1000,
        'type'=>'goal',
        'user_id'=>$user->id
    ]);
    $budget=Budget::first();
    expect($budget->user_id)->toBe($user->id);
    
});

test('creates a budget and redirect with success message',function(){
    /** @var \App\Models\User $user */
     $user=User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $response=$this->actingAs($user)->post(route('budgets.store'),[
        'name'=>'viaje al rio',
        'amount'=>1000,
        'type'=>'goal'
    ]);
    $budget=Budget::first();
    $response->assertRedirect(route('budgets.show',$budget));
    $response->assertSessionHas('success','Presupuestos creado correctamente');
    
});

test('does not allow unverifiend users to create budgets',function(){
     $user=User::factory()->create([
        'email_verified_at' => null,
    ]);
    $this->actingAs($user)->post(route('budgets.store'),[
        'name'=>'viaje al rio',
        'amount'=>1000,
        'type'=>'goal'
    ]);
    $response=$this->actingAs($user)->post(route('budgets.store'),[
        'name'=>'viaje al rio',
        'amount'=>1000,
        'type'=>'goal'
    ]);
    $response->assertRedirect(route('verification.notice'));

});
test('validates amount must be greater than zero', function () {
    $user=User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $response=$this->actingAs($user)
    ->from(route('budgets.create'))->post(route('budgets.store'),[
        'name'=>'boda',
        'amount'=>'-10',
        'type'=>'general'
    ]);
    $response->assertRedirect(route('budgets.create'));
    $response->assertSessionHasErrors(['amount']);
});
test('validates type must be valid', function () {
    $user=User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $response=$this->actingAs($user)
    ->from(route('budgets.create'))->post(route('budgets.store'),[
        'name'=>'boda',
        'amount'=>'100',
        'type'=>'not_valid'
    ]);
    $response->assertRedirect(route('budgets.create'));
    $response->assertSessionHasErrors(['type']);
});
test('accept valid budget types', function () {
    $user=User::factory()->create([
        'email_verified_at' => now(),
    ]);
    $response=$this->actingAs($user)
    ->post(route('budgets.store'),[
        'name'=>'boda',
        'amount'=>'100',
        'type'=>'general'
    ]);

    $response->assertSessionDoesntHaveErrors();
    $this->assertDatabaseHas('budgets',['type'=>'general']);
});