<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Button extends Component
{
    public string $type;
    public string $class;
    public ?string $onclick;

    /**
     * Membuat instance baru dari komponen Button.
     *
     * @param string $type
     * @param string $class
     * @param string|null $onclick
     */
    public function __construct(
        string $type = 'button',
        string $class = 'primary',
        string $onclick = null
    ) {
        $this->type = $type;
        $this->class = $class;
        $this->onclick = $onclick;
    }

    /**
     * Mengembalikan tampilan yang mewakili komponen ini.
     */
    public function render(): View|Closure|string
    {
        return view('components.button');
    }
}
