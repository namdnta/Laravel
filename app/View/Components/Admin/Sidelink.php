<?php

namespace App\View\Components\Admin;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Sidelink extends Component
{
    public $href;
    public $icon;
    public $title;
    public $active;

    /**
     * Create a new component instance.
     */
    public function __construct($href = '#', $icon = 'fas fa-circle', $title = 'Menu', $active = false)
    {
        $this->href = $href;
        $this->icon = $icon;
        $this->title = $title;
        $this->active = $active;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.admin.sidelink');
    }
}
