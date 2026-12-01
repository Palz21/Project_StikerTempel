<div>
    <div class="page-head">
        <div class="page-meta">
            <span>{{ $shop->shop_name }}</span>
            <span>·</span>
            <span>Pre-order kemasan custom & sablon</span>
        </div>
        <h1 class="page-title">Formulir pesanan cetak</h1>
        <p class="page-sub">
            Lengkapi spesifikasi gelas cup, plastik kemasan, sablon DTF, atau stiker di bawah ini. Setelah terkirim, Anda langsung memperoleh tautan pribadi untuk memantau progres dan menyetujui desain.
        </p>
    </div>

    @if ($errorMessage)
        <div class="alert alert-danger">{{ $errorMessage }}</div>
    @endif

    <form wire:submit="submitOrder">
        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">1. Identitas & kontak pemesan</h2>
                    <p class="card-sub">Nomor WhatsApp aktif digunakan untuk mengirim estimasi harga dan pratinjau mockup</p>
                </div>
            </div>

            <div class="grid-2">
                <div class="field">
                    <label class="label" for="customer_name">Nama lengkap atau usaha <span class="req">*</span></label>
                    <input id="customer_name" type="text" class="input" wire:model="customer_name" placeholder="Kopi Senja Sidoarjo" required>
                    @error('customer_name') <span class="err">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label" for="customer_wa">Nomor WhatsApp aktif <span class="req">*</span></label>
                    <input id="customer_wa" type="tel" class="input mono" wire:model="customer_wa" placeholder="081234567890" required>
                    @error('customer_wa') <span class="err">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label" for="pickup_method">Metode pengambilan <span class="req">*</span></label>
                    <select id="pickup_method" class="select" wire:model="pickup_method">
                        @foreach ($pickupMethods as $method)
                            <option value="{{ $method->value }}">{{ $method->label() }}</option>
                        @endforeach
                    </select>
                    @error('pickup_method') <span class="err">{{ $message }}</span> @enderror
                </div>

                <div class="field">
                    <label class="label" for="notes">Catatan tambahan</label>
                    <input id="notes" type="text" class="input" wire:model="notes" placeholder="Target selesai atau catatan warna tinta">
                    @error('notes') <span class="err">{{ $message }}</span> @enderror
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">2. Rincian produk & spesifikasi cetak</h2>
                    <p class="card-sub">Kolom spesifikasi menyesuaikan kategori layanan yang dipilih</p>
                </div>
                <button type="button" class="btn btn-outline btn-sm" wire:click="addItem">
                    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Tambah item</span>
                </button>
            </div>

            <div style="display:flex; flex-direction:column; gap:16px;">
                @foreach ($items as $idx => $item)
                    <div class="subpanel" wire:key="public-item-{{ $idx }}">
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
                            <span class="mono" style="font-size:13px; font-weight:500; color:var(--text);">Item #{{ $idx + 1 }}</span>
                            @if (count($items) > 1)
                                <button type="button" class="btn btn-danger-ghost" wire:click="removeItem({{ $idx }})">
                                    Hapus item
                                </button>
                            @endif
                        </div>

                        <div class="grid-2" style="margin-bottom:16px;">
                            <div class="field">
                                <label class="label">Kategori layanan <span class="req">*</span></label>
                                <select class="select" wire:model.live="items.{{ $idx }}.category">
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="field">
                                <label class="label">Jumlah pesanan (qty) <span class="req">*</span></label>
                                <input type="number" min="1" class="input mono" wire:model="items.{{ $idx }}.qty" placeholder="500">
                                @error("items.{$idx}.qty") <span class="err">{{ $message }}</span> @enderror
                            </div>

                            <div class="field span-full">
                                <label class="label">Nama produk atau kebutuhan <span class="req">*</span></label>
                                <input type="text" class="input" wire:model="items.{{ $idx }}.item_name" placeholder="Sablon Cup Es Kopi 16oz atau Stiker Label Botol">
                                @error("items.{$idx}.item_name") <span class="err">{{ $message }}</span> @enderror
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
                                    <label style="display:inline-flex; align-items:center; gap:8px; font-size:14px; color:var(--text); cursor:pointer;">
                                        <input type="checkbox" wire:model="items.{{ $idx }}.specs.bringOwnApparel" style="width:16px; height:16px; accent-color:var(--accent);">
                                        <span>Membawa kaos atau pakaian polosan sendiri ke workshop</span>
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
                            <div wire:loading wire:target="logoFiles.{{ $idx }}" class="hint">Mengunggah gambar</div>
                            @error("logoFiles.{$idx}") <span class="err">{{ $message }}</span> @enderror
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <div class="alert alert-neutral">
            Setelah dikirim, tim {{ $shop->shop_name }} akan meninjau spesifikasi Anda, menetapkan harga final, dan mengunggah lembar pratinjau mockup sebelum naik cetak.
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="submitOrder">Kirim pesanan</span>
            <span wire:loading wire:target="submitOrder">Memproses pesanan</span>
        </button>
    </form>
</div>
