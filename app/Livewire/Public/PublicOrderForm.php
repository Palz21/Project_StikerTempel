<?php

namespace App\Livewire\Public;

use App\Enums\PickupMethod;
use App\Enums\ServiceCategory;
use App\Models\Order;
use App\Models\ShopSetting;
use App\Services\OrderService;
use DomainException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.public')]
class PublicOrderForm extends Component
{
    use WithFileUploads;

    public string $customer_name = '';

    public string $customer_wa = '';

    public string $pickup_method = 'SELF_PICKUP';

    public string $notes = '';

    /**
     * @var array<int, array<string, mixed>>
     */
    public array $items = [];

    /**
     * @var array<int, TemporaryUploadedFile|null>
     */
    public array $logoFiles = [];

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $requested = strtoupper((string) request()->query('category', ServiceCategory::CUP->value));
        $allowed = array_map(static fn (ServiceCategory $case): string => $case->value, ServiceCategory::cases());
        $initialCategory = in_array($requested, $allowed, true) ? $requested : ServiceCategory::CUP->value;

        $this->items = [$this->makeDefaultItem($initialCategory)];
    }

    public function addItem(): void
    {
        $this->items[] = $this->makeDefaultItem(ServiceCategory::CUP->value);
    }

    public function removeItem(int $index): void
    {
        if (count($this->items) <= 1) {
            return;
        }

        unset($this->items[$index], $this->logoFiles[$index]);
        $this->items = array_values($this->items);
        $this->logoFiles = array_values($this->logoFiles);
    }

    public function clearLogoFile(int $index): void
    {
        if (array_key_exists($index, $this->logoFiles)) {
            $this->logoFiles[$index] = null;
        }
        $this->resetErrorBag("logoFiles.{$index}");
    }

    public function selectCategory(int $index, string $category): void
    {
        if (! isset($this->items[$index])) {
            return;
        }

        $this->items[$index]['category'] = $category;
        $this->items[$index]['specs'] = $this->defaultSpecsForCategory($category);
    }

    public function updatedItems(mixed $value, ?string $key = null): void
    {
        if ($key === null || ! str_ends_with($key, '.category')) {
            return;
        }

        $parts = explode('.', $key);
        $index = (int) $parts[0];
        $newCategory = (string) $value;

        if (isset($this->items[$index])) {
            $this->items[$index]['specs'] = $this->defaultSpecsForCategory($newCategory);
        }
    }

    public function submitOrder(OrderService $orderService): void
    {
        $this->errorMessage = null;

        $rules = [
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'customer_wa' => ['required', 'string', 'min:9', 'max:25'],
            'pickup_method' => ['required', 'in:SELF_PICKUP,INSTANT_COURIER,EXPEDITION'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.category' => ['required', 'in:CUP,PLASTIK,DTF_BAJU,STIKER,LAINNYA'],
            'items.*.item_name' => ['required', 'string', 'min:2', 'max:150'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'logoFiles.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        foreach ($this->items as $idx => $item) {
            $cat = $item['category'] ?? '';
            if ($cat === ServiceCategory::CUP->value) {
                $rules["items.{$idx}.specs.size"] = ['required', 'string', 'max:30'];
                $rules["items.{$idx}.specs.cupType"] = ['required', 'in:Datar,Oval'];
                $rules["items.{$idx}.specs.colorCount"] = ['required', 'integer', 'min:1', 'max:6'];
                $rules["items.{$idx}.specs.lidType"] = ['required', 'string', 'max:40'];
            } elseif ($cat === ServiceCategory::PLASTIK->value) {
                $rules["items.{$idx}.specs.size"] = ['required', 'string', 'max:40'];
                $rules["items.{$idx}.specs.plasticColor"] = ['required', 'string', 'max:50'];
                $rules["items.{$idx}.specs.colorCount"] = ['required', 'integer', 'min:1', 'max:6'];
                $rules["items.{$idx}.specs.sides"] = ['required', 'in:1 Sisi,2 Sisi'];
            } elseif ($cat === ServiceCategory::DTF_BAJU->value) {
                $rules["items.{$idx}.specs.apparelType"] = ['required', 'string', 'max:50'];
                $rules["items.{$idx}.specs.bringOwnApparel"] = ['boolean'];
                $rules["items.{$idx}.specs.printArea"] = ['required', 'string', 'max:50'];
                $rules["items.{$idx}.specs.sizeBreakdown"] = ['required', 'string', 'max:200'];
            } elseif ($cat === ServiceCategory::STIKER->value) {
                $rules["items.{$idx}.specs.material"] = ['required', 'string', 'max:50'];
                $rules["items.{$idx}.specs.size"] = ['required', 'string', 'max:80'];
                $rules["items.{$idx}.specs.cutType"] = ['required', 'string', 'max:50'];
                $rules["items.{$idx}.specs.lamination"] = ['required', 'string', 'max:50'];
            } else {
                $rules["items.{$idx}.specs.customNotes"] = ['required', 'string', 'min:3', 'max:500'];
            }
        }

        $this->validate($rules, [
            'customer_name.required' => 'Nama lengkap / nama usaha wajib diisi.',
            'customer_wa.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'items.*.item_name.required' => 'Nama item pesanan wajib diisi.',
            'items.*.qty.min' => 'Jumlah pesanan minimal 1.',
            'logoFiles.*.mimes' => 'File logo harus berformat JPG, PNG, atau WEBP.',
            'logoFiles.*.max' => 'Ukuran file logo maksimal 2 MB.',
        ]);

        try {
            $preparedItems = [];
            foreach ($this->items as $idx => $item) {
                $logoUrl = null;
                $uploadedFile = $this->logoFiles[$idx] ?? null;

                if ($uploadedFile instanceof TemporaryUploadedFile) {
                    $ext = strtolower($uploadedFile->guessExtension() ?: $uploadedFile->getClientOriginalExtension() ?: 'png');
                    if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                        $ext = 'png';
                    }
                    $filename = Str::uuid()->toString().'.'.$ext;
                    Storage::disk('local_uploads')->putFileAs('', $uploadedFile, $filename);
                    $logoUrl = '/files/'.$filename;
                }

                $preparedItems[] = [
                    'category' => $item['category'],
                    'item_name' => $item['item_name'],
                    'specs' => $item['specs'] ?? [],
                    'qty' => (int) $item['qty'],
                    'logo_url' => $logoUrl,
                ];
            }

            $order = $orderService->createFromClientLink(
                data: [
                    'customer_name' => $this->customer_name,
                    'customer_wa' => $this->customer_wa,
                    'pickup_method' => $this->pickup_method,
                    'notes' => $this->notes !== '' ? $this->notes : null,
                ],
                items: $preparedItems,
            );

            $this->redirect(route('public.track', ['uuid' => $order->uuid, 'submitted' => 1]), navigate: true);
        } catch (DomainException $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        $shop = ShopSetting::current();
        $shopWa = Order::normalizeWhatsApp($shop->whatsapp_number);
        $consultText = "Halo Tim {$shop->shop_name}, saya sedang mengisi form pesanan online dan ingin konsultasi bahan/ukuran.";

        return view('livewire.public.public-order-form', [
            'shop' => $shop,
            'categories' => ServiceCategory::cases(),
            'pickupMethods' => PickupMethod::cases(),
            'waConsultUrl' => "https://wa.me/{$shopWa}?text=".rawurlencode($consultText),
        ])->title('Form Pemesanan Online – '.$shop->shop_name);
    }

    /**
     * @return array<string, mixed>
     */
    private function makeDefaultItem(string $category): array
    {
        return [
            'category' => $category,
            'item_name' => '',
            'qty' => 100,
            'specs' => $this->defaultSpecsForCategory($category),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultSpecsForCategory(string $category): array
    {
        return match ($category) {
            ServiceCategory::CUP->value => [
                'size' => '16oz',
                'cupType' => 'Oval',
                'colorCount' => 1,
                'lidType' => 'Tanpa Tutup',
            ],
            ServiceCategory::PLASTIK->value => [
                'size' => '20x30',
                'plasticColor' => 'Putih Susu',
                'colorCount' => 1,
                'sides' => '1 Sisi',
            ],
            ServiceCategory::DTF_BAJU->value => [
                'apparelType' => 'Kaos',
                'bringOwnApparel' => false,
                'printArea' => 'A3',
                'sizeBreakdown' => '',
            ],
            ServiceCategory::STIKER->value => [
                'material' => 'Vinyl',
                'size' => 'Bulat 5cm (A3+)',
                'cutType' => 'Kiss-Cut',
                'lamination' => 'Tanpa Laminasi',
            ],
            default => [
                'customNotes' => '',
            ],
        };
    }
}
