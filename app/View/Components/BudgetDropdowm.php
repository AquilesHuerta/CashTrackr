<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BudgetDropdowm extends Component
{
    /**
     * Create a new component instance.
     */
    public $budget;
    public function __construct($budget)
    {
        $this->budget=$budget;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.budget-dropdowm');
    }
}
