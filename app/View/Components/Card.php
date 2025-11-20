<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Card extends Component
{
    public $image;
    public $buttonText;
    public $buttonLink;

    public function __construct($image = null, $buttonText = null, $buttonLink = null)
    {
        $this->image = $image;
        $this->buttonText = $buttonText;
        $this->buttonLink = $buttonLink;
    }

    public function render()
    {
        return view('components.card');
    }
}
