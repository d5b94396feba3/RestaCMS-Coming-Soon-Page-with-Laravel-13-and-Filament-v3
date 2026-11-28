<x-filament-panels::page>
    <x-filament-panels::form wire:submit="submit">
        <div x-data="{ hideSave: false }" 
             x-init="
                $nextTick(() => {
                    const tabs = $el.querySelectorAll('[role=tab]');
                    tabs.forEach((tab, index) => {
                        if (tab.getAttribute('aria-selected') === 'true' && index === 9) {
                            hideSave = true;
                        }
                        tab.addEventListener('click', () => {
                            hideSave = (index === 9);
                        });
                    });
                });
             ">
            
            {{ $this->form }}

            <div x-show="!hideSave" class="fi-form-actions mt-6 flex justify-end">
                <x-filament-panels::form.actions 
                    :actions="$this->getFormActions()" 
                    alignment="right"
                />
            </div>

        </div>
    </x-filament-panels::form>
</x-filament-panels::page>