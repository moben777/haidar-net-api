<?php

namespace App\Filament\Resources\AuditLogs\Tables;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\DatePicker;

class AuditLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('admin.name')
                    ->label('الأدمن')
                    ->default('System')
                    ->searchable(),

                Tables\Columns\TextColumn::make('action')
                    ->label('الإجراء')
                    ->badge()
                    ->color('info')
                    ->searchable(),

                Tables\Columns\TextColumn::make('target')
                    ->label('الهدف')
                    ->searchable(),

                Tables\Columns\TextColumn::make('description')
                    ->label('الوصف')
                    ->wrap(),

                Tables\Columns\TextColumn::make('ip')
                    ->label('IP'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('الوقت')
                    ->dateTime()
                    ->sortable(),
            ])

            ->filters([

                // 🔹 فلترة حسب نوع الإجراء
                SelectFilter::make('action')
                    ->label('نوع الإجراء')
                    ->options([
                        'login' => 'تسجيل دخول',
                        'send_notification' => 'إرسال إشعار',
                        'update_required_version' => 'تغيير النسخة الإلزامية',
                        'update_setting' => 'تغيير إعداد',
                    ]),

                // 🔹 فلترة حسب الأدمن
                SelectFilter::make('admin_id')
                    ->label('الأدمن')
                    ->relationship('admin', 'name'),

                // 🔹 فلترة حسب التاريخ
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('from')->label('من تاريخ'),
                        DatePicker::make('until')->label('إلى تاريخ'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn (Builder $query, $date) =>
                                    $query->whereDate('created_at', '>=', $date)
                            )
                            ->when(
                                $data['until'] ?? null,
                                fn (Builder $query, $date) =>
                                    $query->whereDate('created_at', '<=', $date)
                            );
                    }),
            ])

            ->recordActions([])
            ->toolbarActions([]);
    }
}
