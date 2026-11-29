<?php

namespace App\Filament\Pages;

use App\Models\Order;
use App\Models\ShopSetting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

/**
 * @property Form $form
 */
class ManageShopSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Pengaturan Workshop';

    protected static ?string $title = 'Pengaturan Workshop Cindy Advertising';

    protected static ?int $navigationSort = 4;

    protected static string $view = 'filament.pages.manage-shop-settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && (bool) $user->is_active;
    }

    public function mount(): void
    {
        $setting = ShopSetting::current();

        $this->form->fill([
            'shop_name' => $setting->shop_name,
            'whatsapp_number' => $setting->whatsapp_number,
            'address' => $setting->address,
            'maps_url' => $setting->maps_url,
            'bank_info' => $setting->bank_info,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Profil & Kontak Workshop')
                    ->description('Informasi ini ditampilkan pada halaman pelacakan pelanggan (/track/{uuid}) dan template pesan WhatsApp.')
                    ->columns(['default' => 1, 'sm' => 2])
                    ->schema([
                        Forms\Components\TextInput::make('shop_name')
                            ->label('Nama Usaha / Workshop')
                            ->required()
                            ->maxLength(120),

                        Forms\Components\TextInput::make('whatsapp_number')
                            ->label('Nomor WhatsApp Admin')
                            ->placeholder('Contoh: 081234567890 atau 6281234567890')
                            ->tel()
                            ->required()
                            ->maxLength(25)
                            ->helperText('Otomatis dinormalisasi ke awalan 628... saat disimpan.'),

                        Forms\Components\Textarea::make('address')
                            ->label('Alamat Lengkap Workshop')
                            ->rows(2)
                            ->required()
                            ->maxLength(500)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('maps_url')
                            ->label('Tautan Google Maps (Opsional)')
                            ->placeholder('https://maps.google.com/...')
                            ->url()
                            ->maxLength(500)
                            ->columnSpanFull()
                            ->helperText('Ditampilkan kepada pelanggan yang memilih metode Ambil Sendiri di Workshop.'),

                        Forms\Components\Textarea::make('bank_info')
                            ->label('Informasi Rekening Pembayaran')
                            ->placeholder("Contoh:\nBCA 1234567890 a.n. Cindy Advertising\nBRI 0987654321 a.n. Ibu Diana")
                            ->rows(3)
                            ->required()
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $validated = $this->form->getState();
        $normalizedWa = Order::normalizeWhatsApp((string) $validated['whatsapp_number']);

        if (strlen($normalizedWa) < 10) {
            Notification::make()
                ->danger()
                ->title('Nomor WhatsApp tidak valid')
                ->body('Masukkan nomor WhatsApp aktif minimal 10 digit.')
                ->send();

            return;
        }

        $setting = ShopSetting::current();
        $setting->update([
            'shop_name' => $validated['shop_name'],
            'whatsapp_number' => $normalizedWa,
            'address' => $validated['address'],
            'maps_url' => ! empty($validated['maps_url']) ? $validated['maps_url'] : null,
            'bank_info' => $validated['bank_info'],
        ]);

        $this->data['whatsapp_number'] = $normalizedWa;

        Notification::make()
            ->success()
            ->title('Pengaturan berhasil disimpan')
            ->body('Profil workshop dan info rekening Cindy Advertising telah diperbarui.')
            ->send();
    }

    public function getPublicOrderUrlProperty(): string
    {
        return url('/order');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('openPublicOrder')
                ->label('Buka Form /order')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(fn (): string => url('/order'), shouldOpenInNewTab: true),
        ];
    }
}
