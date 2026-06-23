<?php

namespace App\Livewire;

use Livewire\Component;

class Task extends Component
{
    public $toBuy= '';
    public $things= [];

    public function addTask(){
        if(empty(trim($this->toBuy))){
            return;
        }

        $this->things[]=[
            'id' =>uniqid(),
            'name'=>$this->toBuy,
            'done'=>false
        ];
    }

    public function completeTask($itemId){

        foreach($this->things as $index=>$item){
            if($item['id']===$itemId){
                $this->things[$index]['done'] =!$item['done'];
                break;
            }
        }

    }
     
    public function deleteItem($itemId){
        $this->things=array_values(
            array_filter($this->things, fn($item) =>$item['id']!==$itemId )
        );
    }



    public function render()
    {
        return view('livewire.task')->layout('layouts.public');
    }
}
