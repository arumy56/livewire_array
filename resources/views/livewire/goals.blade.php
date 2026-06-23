<div>
    {{-- I have not failed. I've just found 10,000 ways that won't work. - Thomas Edison --}}

   
    <div>
         <label >enter your name</label> 
        <input type="text" wire:model="name">
    </div>
    <div><button  wire:click="submit">submit </button></div>
    <div>{{$greeting}}</div>

</div>
