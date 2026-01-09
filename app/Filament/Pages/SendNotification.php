<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification as FilamentNotification;


use BackedEnum;
use UnitEnum;

use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FcmNotification;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

use App\Models\FcmToken;
use App\Models\NotificationLog;

class SendNotification extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationLabel = 'إرسال إشعار';
    protected static string|UnitEnum|null $navigationGroup = 'الإشعارات';
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-bell';
    protected static ?string $title = 'مركز الإشعارات';

    protected string $view = 'filament.pages.send-notification';

    public ?string $titleText = null;
    public ?string $bodyText = null;

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('titleText')
                ->label('عنوان الإشعار')
                ->required(),

            Forms\Components\Textarea::make('bodyText')
                ->label('نص الإشعار')
                ->required(),
        ];
    }

    public function send(): void
    {
        $tokens = FcmToken::pluck('token')->toArray();

        if (empty($tokens)) {
            FilamentNotification::make()
                ->title('خطأ')
                ->body('لا توجد أجهزة مسجّلة')
                ->danger()
                ->send();
            return;
        }

        $message = CloudMessage::new()
            ->withNotification(
                FcmNotification::create(
                    $this->titleText,
                    $this->bodyText
                )
            );

        $report = Firebase::messaging()->sendMulticast($message, $tokens);

        Log::info('FCM Report', [
    'success' => $report->successes()->count(),
    'failure' => $report->failures()->count(),
]);

NotificationLog::create([
    'title' => $this->titleText,
    'body' => $this->bodyText,
    'type' => 'manual',
   'admin_id' => Auth::id(),

    'sent_count' => $report->successes()->count(),
]);


        FilamentNotification::make()
            ->title('تم الإرسال')
            ->body('عدد الأجهزة المستلمة: ' . $report->successes()->count())
            ->success()
            ->send();

        $this->reset(['titleText', 'bodyText']);
    }
}
