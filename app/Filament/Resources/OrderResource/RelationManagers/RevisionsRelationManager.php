<?php

namespace App\Filament\Resources\OrderResource\RelationManagers;

use App\Enums\DesignStatus;
use App\Filament\Resources\OrderResource\Support\OrderUiHelper;
use App\Models\Order;
use App\Models\OrderRevision;
use App\Services\RevisionService;
use DomainException;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class RevisionsRelationManager extends RelationManager
{
    protected static string $relationship = 'revisions';

    protected static ?string $title = 'Riwayat Mockup & Revisi Desain';

    protected static ?string $modelLabel = 'Versi Mockup';

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('version', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('version')
                    ->label('Versi')
                    ->formatStateUsing(fn (int $state): string => "v{$state}")
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('mockup_url')
                    ->label('File Mockup')
                    ->formatStateUsing(fn (): string => 'Buka Gambar Mockup')
                    ->icon('heroicon-o-photo')
                    ->url(fn (OrderRevision $record): ?string => OrderUiHelper::resolveFileUrl($record->mockup_url), shouldOpenInNewTab: true)
                    ->color('info'),

                Tables\Columns\TextColumn::make('admin_note')
                    ->label('Catatan Desainer / Admin')
                    ->placeholder('-')
                    ->wrap(),

                Tables\Columns\TextColumn::make('client_note')
                    ->label('Catatan Revisi Pelanggan')
                    ->placeholder('Belum ada catatan revisi')
                    ->color(fn (?string $state): ?string => filled($state) ? 'warning' : null)
                    ->wrap(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Diunggah Pada')
                    ->dateTime('d M Y, H:i'),
            ])
            ->headerActions([
                Tables\Actions\Action::make('uploadMockup')
                    ->label('+ Unggah Mockup Baru')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->color('primary')
                    ->visible(fn (): bool => ! $this->getOwnerOrder()->status->isRevisionLocked())
                    ->modalHeading('Unggah Versi Mockup Desain Baru')
                    ->modalDescription('Setelah diunggah, status desain otomatis menjadi "Menunggu ACC Pelanggan" di halaman /track/{uuid}.')
                    ->form([
                        Forms\Components\FileUpload::make('mockup_file')
                            ->label('Gambar Mockup (JPG, PNG, WEBP – maks 2 MB)')
                            ->disk('local_uploads')
                            ->visibility('private')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(2048)
                            ->required(),

                        Forms\Components\Textarea::make('admin_note')
                            ->label('Catatan untuk Pelanggan (Opsional)')
                            ->placeholder('Contoh: Ukuran logo sudah disesuaikan proporsi cup 16oz')
                            ->rows(2)
                            ->maxLength(500),
                    ])
                    ->action(function (array $data, RevisionService $revisionService): void {
                        try {
                            $mockupUrl = OrderUiHelper::normalizeStoredUpload((string) $data['mockup_file']);
                            $rev = $revisionService->uploadMockup(
                                order: $this->getOwnerOrder(),
                                mockupUrl: (string) $mockupUrl,
                                adminNote: $data['admin_note'] ?? null,
                            );

                            Notification::make()
                                ->success()
                                ->title("Mockup v{$rev->version} berhasil diunggah")
                                ->body('Pelanggan kini dapat meninjau dan klik Setujui Desain (ACC) lewat tautan pelacakan.')
                                ->send();
                        } catch (DomainException $e) {
                            Notification::make()
                                ->danger()
                                ->title('Gagal mengunggah mockup')
                                ->body($e->getMessage())
                                ->send();
                        }
                    }),

                Tables\Actions\Action::make('markApproved')
                    ->label('Tandai Desain ACC')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(function (): bool {
                        $order = $this->getOwnerOrder();

                        return ! $order->status->isRevisionLocked()
                            && $order->current_mockup_url !== null
                            && $order->design_status !== DesignStatus::APPROVED;
                    })
                    ->action(function (RevisionService $revisionService): void {
                        try {
                            $revisionService->approveDesign($this->getOwnerOrder());
                            Notification::make()
                                ->success()
                                ->title('Desain ditandai Disetujui (ACC)')
                                ->send();
                        } catch (DomainException $e) {
                            Notification::make()
                                ->danger()
                                ->title('Gagal menyetujui desain')
                                ->body($e->getMessage())
                                ->send();
                        }
                    }),
            ])
            ->actions([])
            ->bulkActions([])
            ->emptyStateHeading('Belum ada mockup diunggah')
            ->emptyStateDescription('Unggah mockup desain (v1) agar pelanggan dapat meninjau dan menyetujui lewat halaman /track/{uuid}.')
            ->emptyStateIcon('heroicon-o-photo');
    }

    private function getOwnerOrder(): Order
    {
        /** @var Order $owner */
        $owner = $this->getOwnerRecord();

        return $owner;
    }
}
