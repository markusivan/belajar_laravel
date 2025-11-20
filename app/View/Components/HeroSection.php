<?php

namespace App\View\Components;

use Illuminate\View\Component;

class HeroSection extends Component
{
    public $title;
    public $description;
    public $buttonText;
    public $buttonLink;

    public function __construct($title, $description, $buttonText = null, $buttonLink = '#')
    {
        $this->title = $title;
        $this->description = $description;
        $this->buttonText = $buttonText;
        $this->buttonLink = $buttonLink;
    }

    public function render()
    {
        return view('components.hero-section');
    }
}
