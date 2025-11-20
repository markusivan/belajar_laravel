<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Testimonial extends Component
{
    public $image;
    public $name;
    public $position;
    public $message;

    public function __construct($image, $name, $position, $message)
    {
        $this->image = $image;
        $this->name = $name;
        $this->position = $position;
        $this->message = $message;
    }

    public function render()
    {
        return view('components.testimonial');
    }
}
