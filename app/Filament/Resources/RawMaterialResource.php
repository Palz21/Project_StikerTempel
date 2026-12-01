<?php

namespace App\Filament\Resources;

use App\Enums\ServiceCategory;
use App\Filament\Resources\RawMaterialResource\Pages;
use App\Models\RawMaterial;
use App\Services\InventoryService;
use DomainException;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RawMaterialResource extends Resource
{
    protected static ?string $model = RawMaterial::class;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box';

    protected static ?string $navigationLabel = 'Stok Bahan Baku';

    protected static ?string $modelLabel = 'Bahan Baku';

    protected static ?string $pluralModelLabel = 'Stok Bahan Baku';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        $lowCount = static::getModel()::query()->lowStock()->count();

        return $lowCount > 0 ? (string) $lowCount : null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Jumlah bahan baku yang stoknya menipis';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Bahan Baku Polosan')
                    ->description('Kelola data stok cup polosan, plastik kemasan, kaos polos, dan bahan stiker.')
                    ->columns(['default' => 1, 'sm' => 2])
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Bahan Baku')
                            ->placeholder('Contoh: Cup PP 16oz Oval Polos')
                            ->required()
                            ->maxLength(120)
                            ->columnSpanFull(),

                        Forms\Components\Select::make('category')
                            ->label('Kategori Layanan')
                            ->options(self::categoryOptions())
                            ->required()
                            ->native(false),

                        Forms\Components\TextInput::make('unit')
                            ->label('Satuan Stok')
                            ->default('pcs')
                            ->placeholder('pcs, lembar, roll, dus')
                            ->required()
                            ->maxLength(30),

                        Forms\Components\TextInput::make('stock_qty')
                            ->label('Stok Saat Ini')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->required()
                            ->helperText('Untuk kulakan baru, gunakan tombol "Restock" di daftar tabel agar biaya tercatat ke Arus Kas.'),

                        Forms\Components\TextInput::make('min_stock')
                            ->label('Batas Minimum (Peringatan Menipis)')
                            ->numeric()
                            ->default(100)
                            ->minValue(0)
                            ->required()
                            ->helperText('Status otomatis menjadi "Menipis" saat stok sama dengan atau di bawah batas ini.'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('stock_qty', 'asc')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Bahan')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->description(fn (RawMaterial $record): string => $record->category->label()),

                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn (ServiceCategory $state): string => $state->label())
                    ->color(fn (ServiceCategory $state): string => match ($state) {
                        ServiceCategory::CUP => 'info',
                        ServiceCategory::PLASTIK => 'primary',
                        ServiceCategory::DTF_BAJU => 'warning',
                        ServiceCategory::STIKER => 'success',
                        ServiceCategory::LAINNYA => 'gray',
                    })
                    ->visibleFrom('md')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('stock_qty')
                    ->label('Stok Tersedia')
                    ->numeric(decimalPlaces: 0, decimalSeparator: ',', thousandsSeparator: '.')
                    ->suffix(fn (RawMaterial $record): string => ' '.$record->unit)
                    ->sortable()
                    ->alignEnd(),

                Tables\Columns\TextColumn::make('min_stock')
                    ->label('Batas Min.')
                    ->numeric(decimalPlaces: 0, decimalSeparator: ',', thousandsSeparator: '.')
                    ->suffix(fn (RawMaterial $record): string => ' '.$record->unit)
                    ->sortable()
                    ->alignEnd()
                    ->visibleFrom('sm')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('stock_status_label')
                    ->label('Status')
                    ->badge()
                    ->color(fn (RawMaterial $record): string => $record->is_low_stock ? 'danger' : 'success')
                    ->icon(fn (RawMaterial $record): string => $record->is_low_stock
                        ? 'heroicon-m-exclamation-triangle'
                        : 'heroicon-m-check-circle'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Kategori Layanan')
                    ->options(self::categoryOptions()),

                Tables\Filters\TernaryFilter::make('low_stock')
                    ->label('Status Ketersediaan')
                    ->placeholder('Semua Bahan')
                    ->trueLabel('Stok Menipis')
                    ->falseLabel('Stok Aman')
                    ->queries(
                        true: fn (Builder $query): Builder => $query->lowStock(),
                        false: fn (Builder $query): Builder => $query->whereColumn('stock_qty', '>', 'min_stock'),
                    ),
            ])
            ->actions([
                Tables\Actions\Action::make('restock')
                    ->label('Restock')
                    ->icon('heroicon-o-plus-circle')
                    ->color('success')
                    ->modalHeading(fn (RawMaterial $record): string => "Restock Bahan: {$record->name}")
                    ->modalDescription(fn (RawMaterial $record): string => 'Stok saat ini: '
                        .number_format($record->stock_qty, 0, ',', '.')
                        ." {$record->unit}")
                    ->modalSubmitActionLabel('Simpan Restock')
                    ->form([
                        Forms\Components\TextInput::make('added_qty')
                            ->label('Jumlah Tambahan Stok')
                            ->suffix(fn (?RawMaterial $record): string => $record?->unit ?? 'pcs')
                            ->numeric()
                            ->minValue(1)
                            ->required(),

                        Forms\Components\Toggle::make('record_expense')
                            ->label('Catat biaya kulakan otomatis ke Arus Kas (Pengeluaran)')
                            ->default(true)
                            ->live(),

                        Forms\Components\TextInput::make('total_cost')
                            ->label('Total Biaya Kulakan (Rp)')
                            ->prefix('Rp')
                            ->numeric()
                            ->minValue(1)
                            ->placeholder('Contoh: 450000')
                            ->visible(fn (Forms\Get $get): bool => (bool) $get('record_expense'))
                            ->required(fn (Forms\Get $get): bool => (bool) $get('record_expense')),

                        Forms\Components\Textarea::make('note')
                            ->label('Catatan Kulakan (Opsional)')
                            ->placeholder('Contoh: Kulakan 2 dus dari supplier Sidoarjo')
                            ->rows(2)
                            ->maxLength(255),
                    ])
                    ->action(function (RawMaterial $record, array $data, InventoryService $inventoryService): void {
                        try {
                            $recordExpense = (bool) ($data['record_expense'] ?? false);
                            $updated = $inventoryService->restock(
                                material: $record,
                                addedQty: (int) $data['added_qty'],
                                recordExpense: $recordExpense,
                                totalCost: $recordExpense ? (int) ($data['total_cost'] ?? 0) : 0,
                                note: $data['note'] ?? null,
                            );

                            Notification::make()
                                ->success()
                                ->title('Restock bahan berhasil')
                                ->body($recordExpense
                                    ? "Stok {$updated->name} kini {$updated->stock_qty} {$updated->unit} dan biaya kulakan tercatat di Arus Kas."
                                    : "Stok {$updated->name} berhasil ditambah menjadi {$updated->stock_qty} {$updated->unit}.")
                                ->send();
                        } catch (DomainException $e) {
                            Notification::make()
                                ->danger()
                                ->title('Gagal melakukan restock')
                                ->body($e->getMessage())
                                ->send();
                        }
                    }),

                Tables\Actions\EditAction::make()
                    ->label('Ubah'),

                Tables\Actions\DeleteAction::make()
                    ->label('Hapus'),
            ])
            ->bulkActions([])
            ->emptyStateHeading('Belum ada data bahan baku')
            ->emptyStateDescription('Tambahkan bahan baku polosan seperti gelas cup, plastik kemasan, kaos polos, atau stiker.')
            ->emptyStateIcon('heroicon-o-archive-box');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRawMaterials::route('/'),
            'create' => Pages\CreateRawMaterial::route('/create'),
            'edit' => Pages\EditRawMaterial::route('/{record}/edit'),
        ];
    }

    /**
     * @return array<string, string>
     */
    private static function categoryOptions(): array
    {
        $options = [];
        foreach (ServiceCategory::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
