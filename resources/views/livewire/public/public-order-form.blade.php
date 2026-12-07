<div>
    <div class="hero-band">
        <div style="display:flex; flex-wrap:wrap; align-items:flex-start; justify-content:space-between; gap:14px;">
            <div style="min-width:0; flex:1 1 420px;">
                <div class="page-meta">
                    <span>{{ $shop->shop_name }}</span>
                    <span style="opacity:0.45;" aria-hidden="true">|</span>
                    <span>Pemesanan pre-order tanpa daftar akun</span>
                </div>
                <h1 class="page-title">Formulir pesanan cetak custom</h1>
                <p class="page-sub">
                    Pilih layanan gelas cup, plastik kemasan, sablon DTF, atau stiker di bawah ini. Setelah dikirim, Anda langsung mendapat tautan pribadi untuk memantau progres dan menyetujui desain.
                </p>
            </div>
            <x-weather-widget variant="public" />
        </div>
        <div class="hero-band-actions">
            <a href="{{ route('public.home') }}" wire:navigate class="btn btn-outline btn-sm">
                &larr; Kembali ke Beranda
            </a>
            <a href="{{ route('public.home') }}#lacak-pesanan" wire:navigate class="btn btn-outline btn-sm">
                Cek Status Pesanan
            </a>
        </div>
    </div>

    @if ($errorMessage)
        <div class="alert alert-danger">{{ $errorMessage }}</div>
    @endif

    <form wire:submit="submitOrder" class="split-order">
        {{-- Left main form column --}}
        <div>
            <section class="card">
                <div class="card-header">
                    <div>
                        <h2 class="card-title">1. Identitas & kontak pemesan</h2>
                        <p class="card-sub">Estimasi harga dan pratinjau mockup akan dikirimkan melalui WhatsApp</p>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="field">
                        <label class="label" for="customer_name">Nama lengkap atau usaha <span class="req">*</span></label>
                        <input id="customer_name" type="text" class="input" wire:model.live="customer_name" placeholder="Kopi Senja Sidoarjo" required>
                        @error('customer_name') <span class="err">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label class="label" for="customer_wa">Nomor WhatsApp aktif <span class="req">*</span></label>
                        <input id="customer_wa" type="tel" class="input mono" wire:model="customer_wa" placeholder="081234567890" required>
                        <span class="hint">Dipakai untuk mengirim mockup desain &amp; 4 digit terakhir untuk cek status.</span>
                        @error('customer_wa') <span class="err">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label class="label" for="pickup_method">Metode pengambilan <span class="req">*</span></label>
                        <select id="pickup_method" class="select" wire:model.live="pickup_method">
                            @foreach ($pickupMethods as $method)
                                <option value="{{ $method->value }}">{{ $method->label() }}</option>
                            @endforeach
                        </select>
                        <div class="pickup-info-box">
                            @if ($pickup_method === 'SELF_PICKUP')
                                Ambil langsung di {{ $shop->address }} (Senin–Sabtu, 08.00–17.00 WIB).
                            @elseif ($pickup_method === 'INSTANT_COURIER')
                                Pengiriman via kurir instan area Sidoarjo/Surabaya setelah pesanan selesai &amp; lunas.
                            @else
                                Pengiriman luar kota menggunakan ekspedisi/kargo sesuai konfirmasi ongkir dari admin.
                            @endif
                        </div>
                        @error('pickup_method') <span class="err">{{ $message }}</span> @enderror
                    </div>

                    <div class="field">
                        <label class="label" for="notes">Catatan tambahan</label>
                        <input id="notes" type="text" class="input" wire:model="notes" placeholder="Target tanggal selesai atau warna tinta">
                        @error('notes') <span class="err">{{ $message }}</span> @enderror
                    </div>
                </div>
            </section>

            <section class="card" style="margin-bottom:0;">
                <div class="card-header">
                    <div>
                        <h2 class="card-title">2. Rincian produk & spesifikasi cetak</h2>
                        <p class="card-sub">Ketuk kartu kategori layanan untuk memunculkan spesifikasi yang sesuai</p>
                    </div>
                    <button type="button" class="btn btn-outline btn-sm" wire:click="addItem">
                        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        <span>Tambah item</span>
                    </button>
                </div>

                <div style="display:flex; flex-direction:column; gap:16px;">
                    @foreach ($items as $idx => $item)
                        <div class="subpanel" wire:key="public-item-{{ $idx }}">
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
                                <span class="tag tag-info mono">Item #{{ $idx + 1 }}</span>
                                @if (count($items) > 1)
                                    <button type="button" class="btn btn-danger-ghost" wire:click="removeItem({{ $idx }})">
                                        Hapus item
                                    </button>
                                @endif
                            </div>

                            {{-- Interactive Category Selector Tiles --}}
                            <div class="label" style="margin-bottom:8px;">Kategori layanan <span class="req">*</span></div>
                            <div class="cat-grid">
                                @foreach ($categories as $cat)
                                    @php($isSelected = ($item['category'] ?? '') === $cat->value)
                                    <button
                                        type="button"
                                        class="cat-tile {{ $isSelected ? 'selected' : '' }}"
                                        wire:click="selectCategory({{ $idx }}, '{{ $cat->value }}')"
                                    >
                                        <span class="cat-tile-icon" aria-hidden="true">
                                            @if ($cat->value === 'CUP')
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1.5 13h-9L6 7Z" /><path d="M5 7h14" /><path d="M9 7V4h6v3" /></svg>
                                            @elseif ($cat->value === 'PLASTIK')
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l1 12H5L6 8Z" /><path d="M9 8V6a3 3 0 0 1 6 0v2" /></svg>
                                            @elseif ($cat->value === 'DTF_BAJU')
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 4 4 7l2 3 2-1v11h8V9l2 1 2-3-4-3-2 2h-4L8 4Z" /></svg>
                                            @elseif ($cat->value === 'STIKER')
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v6l-6 7H7a3 3 0 0 1-3-3V7Z" /><path d="M14 20v-4a3 3 0 0 1 3-3h3" /></svg>
                                            @else
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="14" x="5" y="5" rx="3" /><path d="M9 12h6M12 9v6" /></svg>
                                            @endif
                                        </span>
                                        <span>{{ $cat->label() }}</span>
                                    </button>
                                @endforeach
                            </div>

                            <div class="grid-2" style="margin-bottom:16px;">
                                <div class="field">
                                    <label class="label">Nama produk atau kebutuhan <span class="req">*</span></label>
                                    <input type="text" class="input" wire:model="items.{{ $idx }}.item_name" placeholder="Sablon Cup Es Kopi 16oz atau Stiker Botol">
                                    @error("items.{$idx}.item_name") <span class="err">{{ $message }}</span> @enderror
                                </div>

                                <div class="field">
                                    <label class="label">Jumlah pesanan (qty) <span class="req">*</span></label>
                                    <input type="number" min="1" class="input mono" wire:model.live="items.{{ $idx }}.qty" placeholder="500">
                                    @error("items.{$idx}.qty") <span class="err">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            @if (($item['category'] ?? '') === 'CUP')
                                <div class="grid-2" style="margin-bottom:16px;">
                                    <div class="field">
                                        <label class="label">Ukuran gelas cup</label>
                                        <select class="select" wire:model="items.{{ $idx }}.specs.size">
                                            <option value="12oz">12 oz</option>
                                            <option value="14oz">14 oz</option>
                                            <option value="16oz">16 oz</option>
                                            <option value="18oz">18 oz</option>
                                            <option value="22oz">22 oz</option>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label class="label">Model cup</label>
                                        <select class="select" wire:model="items.{{ $idx }}.specs.cupType">
                                            <option value="Oval">Oval (U-Cup)</option>
                                            <option value="Datar">Datar (Flat Bottom)</option>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label class="label">Jumlah warna sablon</label>
                                        <input type="number" min="1" max="6" class="input mono" wire:model="items.{{ $idx }}.specs.colorCount">
                                    </div>
                                    <div class="field">
                                        <label class="label">Pilihan tutup (lid)</label>
                                        <select class="select" wire:model="items.{{ $idx }}.specs.lidType">
                                            <option value="Tanpa Tutup">Tanpa tutup</option>
                                            <option value="Flat">Tutup datar (Flat lid)</option>
                                            <option value="Dome">Tutup cembung (Dome lid)</option>
                                            <option value="Sealer">Lid sealer roll</option>
                                        </select>
                                    </div>
                                </div>
                            @elseif (($item['category'] ?? '') === 'PLASTIK')
                                <div class="grid-2" style="margin-bottom:16px;">
                                    <div class="field">
                                        <label class="label">Ukuran plastik (cm)</label>
                                        <input type="text" class="input mono" wire:model="items.{{ $idx }}.specs.size" placeholder="20x30">
                                        @error("items.{$idx}.specs.size") <span class="err">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="field">
                                        <label class="label">Warna dasar plastik</label>
                                        <input type="text" class="input" wire:model="items.{{ $idx }}.specs.plasticColor" placeholder="Putih susu, hitam, atau bening">
                                        @error("items.{$idx}.specs.plasticColor") <span class="err">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="field">
                                        <label class="label">Jumlah warna tinta</label>
                                        <input type="number" min="1" max="6" class="input mono" wire:model="items.{{ $idx }}.specs.colorCount">
                                    </div>
                                    <div class="field">
                                        <label class="label">Sisi sablon</label>
                                        <select class="select" wire:model="items.{{ $idx }}.specs.sides">
                                            <option value="1 Sisi">1 sisi (depan saja)</option>
                                            <option value="2 Sisi">2 sisi (depan & belakang)</option>
                                        </select>
                                    </div>
                                </div>
                            @elseif (($item['category'] ?? '') === 'DTF_BAJU')
                                <div class="grid-2" style="margin-bottom:16px;">
                                    <div class="field">
                                        <label class="label">Jenis pakaian</label>
                                        <select class="select" wire:model="items.{{ $idx }}.specs.apparelType">
                                            <option value="Kaos">Kaos Cotton Combed</option>
                                            <option value="Polo">Kaos kerah / Polo</option>
                                            <option value="Hoodie">Jaket / Hoodie</option>
                                            <option value="Flanel">Kemeja / Flanel</option>
                                            <option value="Totebag">Totebag / kain</option>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label class="label">Area cetak DTF</label>
                                        <select class="select" wire:model="items.{{ $idx }}.specs.printArea">
                                            <option value="Logo Dada">Logo dada (10x10 cm)</option>
                                            <option value="A4">Ukuran A4</option>
                                            <option value="A3">Ukuran A3</option>
                                            <option value="Depan + Belakang">Depan & belakang</option>
                                        </select>
                                    </div>
                                    <div class="field span-full">
                                        <label class="ca-toggle-row">
                                            <input type="checkbox" class="ca-toggle-input" wire:model="items.{{ $idx }}.specs.bringOwnApparel">
                                            <span class="ca-toggle-track" aria-hidden="true">
                                                <span class="ca-toggle-thumb"></span>
                                            </span>
                                            <span>Membawa kaos atau pakaian polosan sendiri ke toko</span>
                                        </label>
                                    </div>
                                    <div class="field span-full">
                                        <label class="label">Rincian ukuran pakaian <span class="req">*</span></label>
                                        <input type="text" class="input" wire:model="items.{{ $idx }}.specs.sizeBreakdown" placeholder="S=2, M=8, L=10, XL=5">
                                        @error("items.{$idx}.specs.sizeBreakdown") <span class="err">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            @elseif (($item['category'] ?? '') === 'STIKER')
                                <div class="grid-2" style="margin-bottom:16px;">
                                    <div class="field">
                                        <label class="label">Bahan stiker</label>
                                        <select class="select" wire:model="items.{{ $idx }}.specs.material">
                                            <option value="Vinyl">Stiker Vinyl putih (tahan air)</option>
                                            <option value="Chromo">Stiker Chromo (kertas)</option>
                                            <option value="Transparan">Stiker Vinyl transparan</option>
                                            <option value="Hologram">Stiker hologram</option>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label class="label">Ukuran satuan atau lembar <span class="req">*</span></label>
                                        <input type="text" class="input" wire:model="items.{{ $idx }}.specs.size" placeholder="Bulat 5cm / lembar A3+">
                                        @error("items.{$idx}.specs.size") <span class="err">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="field">
                                        <label class="label">Jenis cutting</label>
                                        <select class="select" wire:model="items.{{ $idx }}.specs.cutType">
                                            <option value="Kiss-Cut">Kiss-Cut (lembaran tinggal kelupas)</option>
                                            <option value="Die-Cut">Die-Cut (putus satuan)</option>
                                            <option value="Potong Persegi">Potong persegi</option>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label class="label">Laminasi</label>
                                        <select class="select" wire:model="items.{{ $idx }}.specs.lamination">
                                            <option value="Tanpa Laminasi">Tanpa laminasi</option>
                                            <option value="Glossy">Glossy (mengkilap)</option>
                                            <option value="Doff">Doff (matte)</option>
                                        </select>
                                    </div>
                                </div>
                            @else
                                <div class="field" style="margin-bottom:16px;">
                                    <label class="label">Rincian spesifikasi khusus <span class="req">*</span></label>
                                    <textarea class="textarea" wire:model="items.{{ $idx }}.specs.customNotes" placeholder="Jelaskan bahan, ukuran, dan warna yang diinginkan"></textarea>
                                    @error("items.{$idx}.specs.customNotes") <span class="err">{{ $message }}</span> @enderror
                                </div>
                            @endif

                            <div class="field">
                                <label class="label">File logo atau desain mentah (JPG, PNG, WEBP maks 2 MB)</label>
                                <input type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="input" style="padding:6px 10px;" wire:model="logoFiles.{{ $idx }}">
                                <div wire:loading wire:target="logoFiles.{{ $idx }}" class="hint">Mengunggah gambar...</div>
                                @php($uploadedLogo = $logoFiles[$idx] ?? null)
                                @if ($uploadedLogo instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
                                    <div class="upload-preview-card">
                                        <div style="display:flex; align-items:center; gap:10px; min-width:0;">
                                            @if (method_exists($uploadedLogo, 'isPreviewable') && $uploadedLogo->isPreviewable())
                                                <img src="{{ $uploadedLogo->temporaryUrl() }}" alt="Pratinjau logo item {{ $idx + 1 }}" class="upload-preview-thumb">
                                            @endif
                                            <div style="min-width:0;">
                                                <div style="font-size:12.5px; font-weight:600; color:var(--text); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                                    {{ $uploadedLogo->getClientOriginalName() }}
                                                </div>
                                                <div class="mono" style="font-size:11px; color:var(--text-muted);">
                                                    {{ number_format(($uploadedLogo->getSize() ?? 0) / 1024, 0, ',', '.') }} KB &ndash; Siap dikirim
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-danger-ghost" wire:click="clearLogoFile({{ $idx }})">
                                            Hapus
                                        </button>
                                    </div>
                                @endif
                                @error("logoFiles.{$idx}") <span class="err">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- Right sticky summary & submission rail --}}
        <aside class="sticky-rail">
            <div class="card ca-sweep-card">
                <h2 class="card-title" style="margin-bottom:12px;">Ringkasan pesanan</h2>

                <div class="stat-line">
                    <span style="color:var(--text-secondary);">Pemesan</span>
                    <span style="font-weight:500; text-align:right;">{{ $customer_name !== '' ? $customer_name : '-' }}</span>
                </div>
                <div class="stat-line">
                    <span style="color:var(--text-secondary);">Pengambilan</span>
                    <span style="font-weight:500; text-align:right; font-size:12.5px;">
                        {{ \App\Enums\PickupMethod::tryFrom($pickup_method)?->label() ?? $pickup_method }}
                    </span>
                </div>
                <div class="stat-line">
                    <span style="color:var(--text-secondary);">Jumlah item</span>
                    <span class="mono" style="font-weight:500;">{{ count($items) }} layanan</span>
                </div>

                <div class="summary-item-list">
                    @foreach ($items as $sIdx => $sItem)
                        <div class="summary-item-row">
                            <span style="color:var(--text-secondary); min-width:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                                #{{ $sIdx + 1 }} {{ \App\Enums\ServiceCategory::tryFrom($sItem['category'] ?? '')?->label() ?? ($sItem['category'] ?? '') }}
                            </span>
                            <span class="mono" style="font-weight:600; color:var(--text); flex-shrink:0;">
                                {{ number_format((int) ($sItem['qty'] ?? 0), 0, ',', '.') }} pcs
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="stat-line" style="margin-bottom:16px;">
                    <span style="color:var(--text-secondary);">Total kuantitas</span>
                    <span class="mono" style="font-weight:600; color:var(--accent-ink);">
                        {{ number_format(collect($items)->sum(fn ($i) => (int) ($i['qty'] ?? 0)), 0, ',', '.') }} pcs
                    </span>
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="submitOrder">Kirim pesanan sekarang</span>
                    <span wire:loading wire:target="submitOrder">Memproses pesanan</span>
                </button>
            </div>

            <div class="card ca-sweep-card" style="margin-bottom:0;">
                <h3 class="card-title" style="font-size:14px; margin-bottom:10px;">Alur setelah kirim</h3>
                <ol style="margin:0 0 14px; padding-left:18px; color:var(--text-secondary); font-size:13px; display:flex; flex-direction:column; gap:8px;">
                    <li>Anda langsung menerima tautan nota digital pribadi.</li>
                    <li>Admin menghitung harga final dan mengunggah lembar mockup.</li>
                    <li>Anda memeriksa desain lalu klik ACC sebelum naik cetak.</li>
                </ol>
                <a href="{{ $waConsultUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm btn-block">
                    <span>Tanya Bahan / Harga via WhatsApp</span>
                </a>
            </div>
        </aside>
    </form>
</div>
