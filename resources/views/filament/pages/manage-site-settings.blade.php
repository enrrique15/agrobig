<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}

        <div class="flex justify-end pt-2">
            <x-filament::button type="submit" icon="heroicon-o-check">
                Guardar configuración
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
