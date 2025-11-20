<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Input extends Component
{
    public string $label;
    public string $name;
    public string $type;
    public string $value;
    public string $placeholder;

    /**
     * Membuat instance komponen baru.
     *
     * @param string $label
     * @param string $name
     * @param string $type
     * @param string $value
     * @param string $placeholder
     */
    public function __construct(
        string $label,
        string $name,
        string $type = 'text',
        string $value = '',
        string $placeholder = ''
    ) {
        $this->label = $label;
        $this->name = $name;
        $this->type = $type;
        $this->value = $value;
        $this->placeholder = $placeholder;
    }

    /**
     * Mengembalikan tampilan yang mewakili komponen ini.
     */
    public function render(): View|Closure|string
    {
        return view('components.input');
    }
}
