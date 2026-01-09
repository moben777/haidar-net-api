<x-filament::page>
    {{-- إرسال إشعار فوري --}}
    <x-filament::section
        heading="إرسال إشعار فوري"
        description="يتم إرسال الإشعار لجميع مستخدمي التطبيق"
    >
        <form wire:submit.prevent="send">
            {{ $this->form }}

            <x-filament::button
                type="submit"
                class="mt-4"
                color="primary"
            >
                إرسال الإشعار
            </x-filament::button>
        </form>
    </x-filament::section>
</x-filament::page>
