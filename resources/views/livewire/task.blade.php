<div>
    <h2>My Tasks</h2>

    <div style="margin-bottom: 15px;">
        <input type="text" wire:model="toBuy" placeholder="What needs to be done?">
        <button wire:click="addTask">Add Task</button>
    </div>

    <ul style="list-style-type: none; padding: 0;">
        @foreach ($things as $item)
            {{-- WIRE:KEY IS MANDATORY IN LIVEWIRE LOOPS --}}
            <li style="margin-bottom: 10px; display: flex; align-items: center; gap: 10px;" wire:key="item.{{ $item['id'] }}">
                
                {{-- Task Name (with conditional strikethrough) --}}
                <span style="{{ $item['done'] ? 'text-decoration: line-through; color: gray;' : '' }}">
                    {{ $item['name'] }}
                </span>

                {{-- Toggle Button --}}
                <button wire:click="completeTask('{{ $item['id'] }}')">
                    {{ $item['done'] ? 'Undo' : 'Complete' }}
                </button>

                {{-- Delete Button --}}
                <button wire:click="deleteItem('{{ $item['id'] }}')" style="color: red;">
                    Delete
                </button>
            </li>
        @endforeach
    </ul>
</div>