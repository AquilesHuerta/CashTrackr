<?php

namespace App\Policies;

use App\Models\Budget;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BudgetPolicy
{
    public function view(User $user, Budget $budget): Response
    {
        return $user->id===$budget->user_id?Response::allow():Response::deny('denegado');
    }

    /**
     * Determine whether the user can create models.
     */
  
  

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Budget $budget):Response
    {
        return $user->id===$budget->user_id?Response::allow():Response::deny('denegado');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Budget $budget): Response
    {
        return $user->id===$budget->user_id?Response::allow():Response::deny('denegado');
    }

  
}
