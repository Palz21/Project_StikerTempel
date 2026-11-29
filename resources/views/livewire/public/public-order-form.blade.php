<div>
    <div style="margin-bottom: 1.25rem;">
        <span class="badge badge-info" style="margin-bottom: 0.5rem;">Pemesanan Pre-Order Tanpa Login</span>
        <h1 style="margin: 0; font-size: 1.45rem; font-weight: 750; letter-spacing: -0.02em;">
            Formulir Pemesanan {{ $shop->shop_name }}
        </h1>
        <p style="margin: 0.35rem 0 0; font-size: 0.9rem; color: var(--muted);">
            Isi rincian pesanan kemasan custom, sablon DTF, atau stiker Anda. Setelah dikirim, Anda langsung mendapat tautan pribadi untuk memantau progres dan desain mockup.
        </p>
    </div>

    @if ($errorMessage)
        <div class="alert alert-danger">{{ $errorMessage }}</div>
    @endif

    <form wire:submit="submitOrder">
        <section class="card">
            <h2 class="card-title">1. Identitas & Kontak Pemesan</h2>
            <p class="card-sub">Pastikan nomor WhatsApp aktif agar admin dapat mengirimkan konfirmasi harga dan mockup desain.</p>

            <div class="grid-2">
                <div class="field">
                    <label class="label" for="customer_name">Nama Lengkap / Nama Usaha <span class="req">*</span></label>
                    <input id="customer_name" type="text" class="input" wire:model="customer_name" placeholder="Contoh: Kopi Senja Sidoarjo" required>
                    @error('customer_name') <span class="err">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label" for="customer_wa">Nomor WhatsApp Aktif <span class="req">*</span></label>
                    <input id="customer_wa" type="tel" class="input" wire:model="customer_wa" placeholder="Contoh: 081234567890" required>
                    @error('customer_wa') <span class="err">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label" for="pickup_method">Metode Pengambilan Barang <span class="req">*</span></label>
                    <select id="pickup_method" class="select" wire:model="pickup_method">
                        @foreach ($pickupMethods as $method)
                            <option value="{{ $method->value }}">{{ $method->label() }}</option>
                        @endforeach
                    </select>
                    @error('pickup_method') <span class="err">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label" for="notes">Catatan Tambahan (Opsional)</label>
                    <input id="notes" type="text" class="input" wire:model="notes" placeholder="Contoh: Butuh untuk grand opening Sabtu depan">
                    @error('notes') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>
        </section>

        <section class="card">
            <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.5rem; margin-bottom:0.85rem;">
                <div>
                    <h2 class="card-title" style="margin-bottom:0.15rem;">2. Rincian Produk & Spesifikasi Cetak</h2>
                    <p class="card-sub" style="margin-bottom:0;">Formulir spesifikasi menyesuaikan kategori layanan yang Anda pilih.</p>
                </div>
                <button type="button" class="btn btn-outline" wire:click="addItem" style="min-height:2.25rem; font-size:0.84rem;">
                    + Tambah Item Lain
                </button>
            </div>

            <div style="display:flex; flex-direction:column; gap:1rem;">
                @foreach ($items as $idx => $item)
                    <div class="subpanel" wire:key="public-item-{{ $idx }}">
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.75rem;">
                            <strong style="font-size:0.9rem;">Item Pesanan #{{ $idx + 1 }}</strong>
                            @if (count($items) > 1)
                                <button type="button" class="btn btn-danger-ghost" wire:click="removeItem({{ $idx }})">
                                    Hapus Item
                                </button>
                            @endif
                        </div>

                        <div class="grid-2" style="margin-bottom:0.85rem;">
                            <div class="field">
                                <label class="label">Kategori Layanan <span class="req">*</span></label>
                                <select class="select" wire:model.live="items.{{ $idx }}.category">
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="field">
                                <label class="label">Jumlah Pesanan (Qty) <span class="req">*</span></label>
                                <input type="number" min="1" class="input" wire:model="items.{{ $idx }}.qty" placeholder="Contoh: 500">
                                @error("items.{$idx}.qty") <span class="err">{{ $message }}</span> @enderror
                            </div>

                            <div class="field" style="grid-column: 1 / -1;">
                                <label class="label">Nama Produk / Kebutuhan <span class="req">*</span></label>
                                <input type="text" class="input" wire:model="items.{{ $idx }}.item_name" placeholder="Contoh: Sablon Cup Es Kopi 16oz / Kaos Komunitas / Stiker Botol">
                                @error("items.{$idx}.item_name") <span class="err">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        {{-- Dynamic Specs per ServiceCategory --}}
                        @if (($item['category'] ?? '') === 'CUP')
                            <div class="grid-2" style="margin-bottom:0.85rem;">
                                <div class="field">
                                    <label class="label">Ukuran Gelas Cup</label>
                                    <select class="select" wire:model="items.{{ $idx }}.specs.size">
                                        <option value="12oz">12 oz</option>
                                        <option value="14oz">14 oz</option>
                                        <option value="16oz">16 oz</option>
                                        <option value="18oz">18 oz</option>
                                        <option value="22oz">22 oz</option>
                                    </select>
                                </div>
                                <div class="field">
                                    <label class="label">Model Cup</label>
                                    <select class="select" wire:model="items.{{ $idx }}.specs.cupType">
                                        <option value="Oval">Oval (U-Cup)</option>
                                        <option value="Datar">Datar (Flat Bottom)</option>
                                    </select>
                                </div>
                                <div class="field">
                                    <label class="label">Jumlah Warna Sablon</label>
                                    <input type="number" min="1" max="6" class="input" wire:model="items.{{ $idx }}.specs.colorCount">
                                </div>
                                <div class="field">
                                    <label class="label">Pilihan Tutup (Lid)</label>
                                    <select class="select" wire:model="items.{{ $idx }}.specs.lidType">
                                        <option value="Tanpa Tutup">Tanpa Tutup</option>
                                        <option value="Flat">Tutup Datar (Flat Lid)</option>
                                        <option value="Dome">Tutup Cembung (Dome Lid)</option>
                                        <option value="Sealer">Lid Sealer Roll</option>
                                    </select>
                                </div>
                            </div>
                        @elseif (($item['category'] ?? '') === 'PLASTIK')
                            <div class="grid-2" style="margin-bottom:0.85rem;">
                                <div class="field">
                                    <label class="label">Ukuran Plastik (cm)</label>
                                    <input type="text" class="input" wire:model="items.{{ $idx }}.specs.size" placeholder="Contoh: 20x30 atau 25x35">
                                    @error("items.{$idx}.specs.size") <span class="err">{{ $message }}</span> @enderror
                                </div>
                                <div class="field">
                                    <label class="label">Warna Dasar Plastik</label>
                                    <input type="text" class="input" wire:model="items.{{ $idx }}.specs.plasticColor" placeholder="Contoh: Putih Susu / Hitam / Bening">
                                    @error("items.{$idx}.specs.plasticColor") <span class="err">{{ $message }}</span> @enderror
                                </div>
                                <div class="field">
                                    <label class="label">Jumlah Warna Tinta</label>
                                    <input type="number" min="1" max="6" class="input" wire:model="items.{{ $idx }}.specs.colorCount">
                                </div>
                                <div class="field">
                                    <label class="label">Sisi Sablon</label>
                                    <select class="select" wire:model="items.{{ $idx }}.specs.sides">
                                        <option value="1 Sisi">1 Sisi (Depan Saja)</option>
                                        <option value="2 Sisi">2 Sisi (Depan & Belakang)</option>
                                    </select>
                                </div>
                            </div>
                        @elseif (($item['category'] ?? '') === 'DTF_BAJU')
                            <div class="grid-2" style="margin-bottom:0.85rem;">
                                <div class="field">
                                    <label class="label">Jenis Pakaian</label>
                                    <select class="select" wire:model="items.{{ $idx }}.specs.apparelType">
                                        <option value="Kaos">Kaos Cotton Combed</option>
                                        <option value="Polo">Kaos Kerah / Polo</option>
                                        <option value="Hoodie">Jaket / Hoodie</option>
                                        <option value="Flanel">Kemeja / Flanel</option>
                                        <option value="Totebag">Totebag / Kain</option>
                                    </select>
                                </div>
                                <div class="field">
                                    <label class="label">Area Cetak DTF</label>
                                    <select class="select" wire:model="items.{{ $idx }}.specs.printArea">
                                        <option value="Logo Dada">Logo Dada (10x10 cm)</option>
                                        <option value="A4">Ukuran A4</option>
                                        <option value="A3">Ukuran A3</option>
                                        <option value="Depan + Belakang">Depan + Belakang</option>
                                    </select>
                                </div>
                                <div class="field" style="grid-column: 1 / -1;">
                                    <label style="display:flex; align-items:center; gap:0.5rem; font-size:0.88rem; cursor:pointer;">
                                        <input type="checkbox" wire:model="items.{{ $idx }}.specs.bringOwnApparel" style="width:1.1rem; height:1.1rem;">
                                        <span>Saya membawa kaos/pakaian polosan sendiri ke workshop</span>
                                    </label>
                                </div>
                                <div class="field" style="grid-column: 1 / -1;">
                                    <label class="label">Rincian Ukuran Pakaian <span class="req">*</span></label>
                                    <input type="text" class="input" wire:model="items.{{ $idx }}.specs.sizeBreakdown" placeholder="Contoh: S=2, M=8, L=10, XL=5">
                                    @error("items.{$idx}.specs.sizeBreakdown") <span class="err">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        @elseif (($item['category'] ?? '') === 'STIKER')
                            <div class="grid-2" style="margin-bottom:0.85rem;">
                                <div class="field">
                                    <label class="label">Bahan Stiker</label>
                                    <select class="select" wire:model="items.{{ $idx }}.specs.material">
                                        <option value="Vinyl">Stiker Vinyl Putih (Anti Air)</option>
                                        <option value="Chromo">Stiker Chromo (Kertas)</option>
                                        <option value="Transparan">Stiker Vinyl Transparan</option>
                                        <option value="Hologram">Stiker Hologram</option>
                                    </select>
                                </div>
                                <div class="field">
                                    <label class="label">Ukuran Satuan / Lembar <span class="req">*</span></label>
                                    <input type="text" class="input" wire:model="items.{{ $idx }}.specs.size" placeholder="Contoh: Bulat 5cm / Lembar A3+">
                                    @error("items.{$idx}.specs.size") <span class="err">{{ $message }}</span> @enderror
                                </div>
                                <div class="field">
                                    <label class="label">Jenis Cutting</label>
                                    <select class="select" wire:model="items.{{ $idx }}.specs.cutType">
                                        <option value="Kiss-Cut">Kiss-Cut (Lembaran Tinggal Kelupas)</option>
                                        <option value="Die-Cut">Die-Cut (Putus Satuan)</option>
                                        <option value="Potong Persegi">Potong Persegi</option>
                                    </select>
                                </div>
                                <div class="field">
                                    <label class="label">Laminasi</label>
                                    <select class="select" wire:model="items.{{ $idx }}.specs.lamination">
                                        <option value="Tanpa Laminasi">Tanpa Laminasi</option>
                                        <option value="Glossy">Glossy (Mengkilap)</option>
                                        <option value="Doff">Doff (Matte)</option>
                                    </select>
                                </div>
                            </div>
                        @else
                            <div class="field" style="margin-bottom:0.85rem;">
                                <label class="label">Rincian Spesifikasi Khusus <span class="req">*</span></label>
                                <textarea class="textarea" wire:model="items.{{ $idx }}.specs.customNotes" placeholder="Jelaskan bahan, ukuran, dan warna yang diinginkan..."></textarea>
                                @error("items.{$idx}.specs.customNotes") <span class="err">{{ $message }}</span> @enderror
                            </div>
                        @endif

                        <div class="field">
                            <label class="label">Unggah File Logo / Desain Mentah (Opsional — JPG, PNG, WEBP maks 2 MB)</label>
                            <input type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="input" style="padding:0.42rem 0.6rem;" wire:model="logoFiles.{{ $idx }}">
                            <div wire:loading wire:target="logoFiles.{{ $idx }}" class="hint">Mengunggah file gambar...</div>
                            @error("logoFiles.{$idx}") <span class="err">{{ $message }}</span> @enderror
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="alert alert-info">
            <strong>Cara Kerja Pre-Order:</strong> Setelah formulir dikirim, tim {{ $shop->shop_name }} akan memeriksa desain Anda, menghitung total harga terbaik, serta mengunggah pratinjau mockup sebelum masuk proses cetak.
        </div>

        <button type="submit" class="btn btn-primary btn-block" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="submitOrder">Kirim Pesanan Sekarang</span>
            <span wire:loading wire:target="submitOrder">Memproses Pesanan...</span>
        </button>
    </form>
</div>
