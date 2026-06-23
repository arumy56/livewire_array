<?php

use Livewire\Component;

new class extends Component
{
    public $count =0;

    public function add(){
        $this->count++;
    }
    //
};
?>

<div>
    {{-- Nothing worth having comes easy. - Theodore Roosevelt --}}
    <button type="button" wire:click="add">increase</button>
    <div>Count {{$count}}</div>
</div>