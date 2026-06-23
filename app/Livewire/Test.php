<?php

namespace App\Livewire;

use Livewire\Component;

class Test extends Component
{
    public $greeting4 = "hello2";

    public function render()
    {
        return view('livewire.test')->layout('layouts.auth');
    }
}
