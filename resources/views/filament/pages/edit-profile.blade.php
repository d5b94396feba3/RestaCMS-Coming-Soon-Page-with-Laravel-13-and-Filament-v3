<x-filament-panels::page>
    <form wire:submit="submit" class="space-y-6">
        {{ $this->form }}

        <div class="flex justify-end">
            <x-filament::button type="submit" size="lg">
                Save Changes
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>