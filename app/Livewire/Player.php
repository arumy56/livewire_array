<?php

namespace App\Livewire;

use Livewire\Component;

class Player extends Component
{
public string $name= '';
public $players=[];
public string $jerseyNo= '';
public string $searchBar= '';
public $filterPlayers=[];
public string $newJerseyNo='';
public $editingPlayerId=null;

public function addPlayer(){
    if(empty(trim($this->name))){
        return;
        }

        foreach($this->players as $existingPlayer){
            if($existingPlayer['jerseyno'] ===$this->jerseyNo){
            // dd("I found a duplicate! The PHP code is working!"); 
        
        $this->addError('jerseyNo', 'This jersey number is already taken!');
        return;
            }
        }

    $this->players[]=[
        'id'=>uniqid(),
        'name'=>$this->name,
        'jerseyno'=>$this->jerseyNo,
        'done'=>false
   ];

   $this->name= '';
   $this->jerseyNo='';
   $this->search();

}

public function completedPlayer($playerId){
    foreach($this->players as $index=>$player){
        if($player['id']===$playerId){
            $this->players[$index]['done']=!$player['done'];
            break;
        }
    }
    $this->search();
}

public function deletePlayer($playerId){
    $this->players=array_values(
        array_filter($this->players, fn($player) =>$player['id']!==$playerId )
    );
    $this->search();
}

public function mount(){
    $this->filterPlayers=$this->players;
}


public function search(){

if(empty(trim($this->searchBar))){
    $this->filterPlayers=$this->players;
    return;
}
    
    $this->filterPlayers=array_filter($this->players, function($player) {
        $searchLower=strtolower($this->searchBar);
        $nameLower=strtolower($player['name']);
        return str_contains($nameLower, $searchLower);
    
    });

}

public function update($playerId){
    foreach($this->players as $player){
        if($player['id']==$playerId){
            $this->newJerseyNo=$player['jerseyno'];
            break;
        }
    }
    $this->editingPlayerId=$playerId;
}

public function save(){

$this->resetErrorBag();


foreach($this->players as $existingPlayer){
    if($existingPlayer['id']==$this->editingPlayerId){
        continue;
    }

    if($existingPlayer['jerseyno'] ==$this->newJerseyNo){
            // dd("I found a duplicate! The PHP code is working!"); 
        
        $this->addError('newJerseyNo', 'This jersey number is already taken!');
        return;
            }
}




    foreach($this->players as $index=>$player){
        if($player['id']===$this->editingPlayerId){
             $this->players[$index]['jerseyno']=$this->newJerseyNo;
             break;          
             
        }
    }

    $this->editingPlayerId = null;
    $this->newJerseyNo = '';
    $this->search();
}

public function cancelEdit()
{
    $this->editingPlayerId = null;
    $this->newJerseyNo = '';
     $this->search(); 
}

    public function render()
    {
        $totalPlayers= count($this->players);
        $signedPlayer=array_filter($this->players,  function($player){
            return $player['done']===true;
        });

        $signedCount=count($signedPlayer);

        $notSigned=$totalPlayers - $signedCount;



        return view('livewire.player', [
            'totalPlayers'=>$totalPlayers,
            'signedPlayer'=>$signedCount,
            'notSigned'=>$notSigned
        ])->layout('layouts.public');
    }
}
