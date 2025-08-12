<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Master extends Component
{
    /**
     * Create a new component instance.
     */
    public $title;
    public $subtitle = null;

    public $styles = null;
    public $scripts = null;
    public $modul;
    public $submodul;
    public $subsubmodul;

    public function __construct($title = null, $subtitle = null, $modul = null, $submodul = null, $subsubmodul = null)
    {
        $this->title = $title ?  $title : env('APP_NAME');
        $this->subtitle = $subtitle ? $subtitle : "Dashboard";
        $this->modul = $modul ? $modul : false;
        $this->submodul = $submodul ? $submodul : false;
        $this->subsubmodul = $subsubmodul ? $subsubmodul : false;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.master');
    }
}
