<div>
    {{-- Act only according to that maxim whereby you can, at the same time, will that it should become a universal law. - Immanuel Kant --}}
    <div>
        <label >enter your favourite food</label>
        <input type="text" wire:model="food">
    </div>
    <div><button wire:click="submit">submit</button></div>
    <div> <button wire:click="clear">Clear food</button> </div>
    <div>{{$favorite}} </div>
</div>
