<x-filament::icon-button
    icon="heroicon-m-bell"
    label="Mark notifications as read">

    <x-slot name="badge">
        ({{ $unreadNotificationsCount ?? 0 }})
    </x-slot>
</x-filament::icon-button>
    
