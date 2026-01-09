<x-filament::page>
    <x-filament::section
        heading="إرسال إشعار فوري"
        description="يتم إرسال الإشعار لجميع مستخدمي التطبيق"
    >
        <form wire:submit.prevent="send">
            {{ $this->form }}

            <x-filament::button type="submit" class="mt-4">
                إرسال الإشعار
            </x-filament::button>
        </form>
    </x-filament::section>

    <x-filament::section
        heading="أدوات تحكم سريعة"
        description="تحكم مباشر في حالة التطبيق"
        class="mt-6"
    >
        <div class="flex gap-3 flex-wrap">
            <x-filament::button color="danger">
                إشعار تحديث إجباري
            </x-filament::button>

            <x-filament::button color="warning">
                إعلان داخل التطبيق
            </x-filament::button>

            <x-filament::button color="gray">
                صيانة طارئة
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament::page>
