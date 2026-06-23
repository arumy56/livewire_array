<?php

namespace App\Livewire;

use Livewire\Component;

class Food extends Component
{
    public string $food='';
    public string $favorite="your favourite food is ";
   

public function submit(){
    if(!empty($this->food)){

        $this->favorite="your favorite food is {$this->food}";
    }

}
public function clear(){
    $this->food='';
    $this->favorite="you have not entered your favourite food ";
}

    public function render()
    {
        return view('livewire.food')->layout('layouts.public');
    }
}
