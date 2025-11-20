<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Alert extends Component
{
    public string $type;
    
    /**
     * Buat instance baru dari komponen alert
     *
     * @param string $type
     */
    public function __construct(string $type)
    {
        $this->type = $type;
    }

    /**
     * Mengembalikan tampilan yang mewakili komponen ini.
     */
    public function render(): View|Closure|string
    {
        return view('components.alert');
    }
}
