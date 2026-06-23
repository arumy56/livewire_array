<?php

namespace App\Livewire;

use Livewire\Component;

class Goals extends Component
{

public string $name = '';
public string $greeting = 'Hello Guest';

public function submit()
{
    $this->greeting = "Hello {$this->name}";
}


    public function render()
    {
        
        return view('livewire.goals') ->layout('layouts.public');
    }
}
