@extends('admin.layouts.app')


@section('title', isset($promo->id) ? 'Edit Promo' : 'Tambah Promo')

@push('styles')
<style>
.form-group { margin-bottom: 20px; }
.form-label { display: block; font-size: 12px; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px; }
.form-input {
    width: 100%; border: 1px solid #e5e7eb; border-radius: 8px;
    padding: 10px 14px; font-size: 14px; color: #1f2937;
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
}
.form-input:focus { border-color: #1a1445; box-shadow: 0 0 0 3px rgba(26,20,69,0.08); }
.form-error { font-size: 12px; color: #dc2626; margin-top: 4px; }
.section-card { background: white; border-radius: 12px; border: 1px solid #f0f0f0; padding: 24px; margin-bottom: 20px; }
.section-title { font-size: 13px; font-weight: 800; color: #1a1445; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 2px solid #f0f0f0; }
</style>
@endpush

@section('content')
<div class="p-6 lg:p-8 max-w-4xl mx-auto">

    {{-- Header --}}
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('admin.promos.index') }}" class="w-9 h-9 flex items-center justify-center rounded-lg border border-gray-200 hover:bg-gray-50 transition">
            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ isset($promo->id) ? 'Edit Promo' : 'Tambah Promo Baru' }}</h1>
            <p class="text-sm text-gray-500 mt-0.5">Dashboard › Promo › {{ isset($promo->id) ? $promo->name : 'Baru' }}</p>
        </div>
    </div>

    <form method="POST"
          action="{{ isset($promo->id) ? route('admin.promos.update', $promo) : route('admin.promos.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if(isset($promo->id)) @method('PUT') @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- LEFT: Main Info --}}
            <div class="lg:col-span-2 space-y-5">

                {{-- Info Dasar --}}
                <div class="section-card">
                    <p class="section-title">Informasi Promo</p>

                    <div class="form-group">
                        <label class="form-label">Nama Promo <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $promo->name) }}"
                               placeholder="Contoh: Promo Lebaran 50% Off"
                               class="form-input @error('name') border-red-400 @enderror">
                        @error('name')<p class="form-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="form-group">
                            <label class="form-label">Tipe Promo <span class="text-red-500">*</span></label>
                            <select name="type" class="form-input @error('type') border-red-400 @enderror">
                                @foreach(['voucher' => 'Voucher Diskon', 'b1g1' => 'Buy 1 Get 1', 'early_bird' => 'Early Bird', 'bundling' => 'Paket Bundling', 'other' => 'Lainnya'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('type', $promo->type) == $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('type')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Kode Voucher</label>
                            <input type="text" name="code" value="{{ old('code', $promo->code) }}"
                                   placeholder="LEBARAN50 (opsional)"
                                   class="form-input font-mono @error('code') border-red-400 @enderror">
                            @error('code')<p class="form-error">{{ $message }}</p>@enderror
                            <p class="text-xs text-gray-400 mt-1">Kosongkan untuk generate otomatis</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" rows="3" placeholder="Deskripsi singkat tentang promo ini..."
                                  class="form-input resize-none @error('description') border-red-400 @enderror">{{ old('description', $promo->description) }}</textarea>
                    </div>
                </div>

                {{-- Diskon --}}
                <div class="section-card">
                    <p class="section-title">Konfigurasi Diskon</p>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="form-group">
                            <label class="form-label">Tipe Diskon <span class="text-red-500">*</span></label>
                            <select name="discount_type" class="form-input" id="discountType" onchange="toggleDiscountType()">
                                <option value="percent" @selected(old('discount_type', $promo->discount_type ?? 'percent') == 'percent')>Persen (%)</option>
                                <option value="fixed" @selected(old('discount_type', $promo->discount_type) == 'fixed')>Nominal (Rp)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" id="discountValueLabel">Nilai Diskon <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium" id="discountPrefix">%</span>
                                <input type="number" name="discount_value"
                                       value="{{ old('discount_value', $promo->discount_value ?? 0) }}"
                                       min="0" step="0.01"
                                       class="form-input pl-8 @error('discount_value') border-red-400 @enderror">
                            </div>
                            @error('discount_value')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="form-group">
                            <label class="form-label">Minimum Pembelian</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">Rp</span>
                                <input type="number" name="min_purchase"
                                       value="{{ old('min_purchase', $promo->min_purchase ?? 0) }}"
                                       min="0" class="form-input pl-9">
                            </div>
                        </div>
                        <div class="form-group" id="maxDiscountField">
                            <label class="form-label">Maksimum Diskon</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm">Rp</span>
                                <input type="number" name="max_discount"
                                       value="{{ old('max_discount', $promo->max_discount) }}"
                                       min="0" placeholder="Opsional" class="form-input pl-9">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Berlaku --}}
                <div class="section-card">
                    <p class="section-title">Periode & Kuota</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="form-group">
                            <label class="form-label">Mulai Berlaku <span class="text-red-500">*</span></label>
                            <input type="date" name="start_date"
                                   value="{{ old('start_date', isset($promo->start_date) ? $promo->start_date->format('Y-m-d') : '') }}"
                                   class="form-input @error('start_date') border-red-400 @enderror">
                            @error('start_date')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Berakhir <span class="text-red-500">*</span></label>
                            <input type="date" name="end_date"
                                   value="{{ old('end_date', isset($promo->end_date) ? $promo->end_date->format('Y-m-d') : '') }}"
                                   class="form-input @error('end_date') border-red-400 @enderror">
                            @error('end_date')<p class="form-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kuota</label>
                        <input type="number" name="quota"
                               value="{{ old('quota', $promo->quota) }}"
                               min="1" placeholder="Kosongkan untuk unlimited"
                               class="form-input @error('quota') border-red-400 @enderror">
                        <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ada batas penggunaan</p>
                    </div>
                </div>

            </div>

            {{-- RIGHT: Sidebar --}}
            <div class="space-y-5">

                {{-- Status & Publish --}}
                <div class="section-card">
                    <p class="section-title">Status</p>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <div class="relative">
                            <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                                   @checked(old('is_active', $promo->is_active ?? true))>
                            <div class="w-11 h-6 bg-gray-200 rounded-full peer-checked:bg-green-500 transition-colors"></div>
                            <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5"></div>
                        </div>
                        <span class="text-sm font-semibold text-gray-700">Promo Aktif</span>
                    </label>
                    <p class="text-xs text-gray-400 mt-2">Promo hanya tampil ke pengguna jika aktif dan dalam periode berlaku</p>
                </div>

                {{-- Banner --}}
                <div class="section-card">
                    <p class="section-title">Banner Promo</p>
                    @if(isset($promo->banner_image) && $promo->banner_image)
                    <img src="{{ asset('storage/' . $promo->banner_image) }}" alt="Banner" class="w-full rounded-lg mb-3 object-cover h-32">
                    @endif
                    <label class="flex flex-col items-center justify-center border-2 border-dashed border-gray-200 rounded-lg p-6 cursor-pointer hover:border-indigo-300 hover:bg-indigo-50/30 transition" for="bannerInput">
                        <svg class="w-8 h-8 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-xs text-gray-400 text-center">Klik untuk upload gambar<br><span class="text-gray-300">PNG, JPG maks 2MB</span></p>
                        <input type="file" id="bannerInput" name="banner_image" accept="image/*" class="hidden" onchange="previewBanner(this)">
                    </label>
                    <img id="bannerPreview" src="" alt="" class="w-full rounded-lg mt-2 hidden object-cover h-32">
                </div>

                {{-- Berlaku untuk --}}
                <div class="section-card">
                    <p class="section-title">Berlaku Untuk</p>
                    @foreach(['Tiket Pertunjukan', 'Souvenir', 'Paket Wisata', 'Semua Produk'] as $item)
                    <label class="flex items-center gap-2 mb-2 cursor-pointer">
                        <input type="checkbox" name="applicable_to[]" value="{{ $item }}"
                               @checked(in_array($item, old('applicable_to', $promo->applicable_to ?? [])))
                               class="w-4 h-4 rounded text-indigo-600">
                        <span class="text-sm text-gray-700">{{ $item }}</span>
                    </label>
                    @endforeach
                </div>

                {{-- Submit --}}
                <div class="flex gap-3">
                    <a href="{{ route('admin.promos.index') }}"
                       class="flex-1 text-center py-3 border border-gray-200 rounded-lg text-sm font-semibold text-gray-600 hover:bg-gray-50 transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="flex-1 py-3 bg-[#1a1445] text-white rounded-lg text-sm font-semibold hover:bg-[#2a2460] transition shadow">
                        {{ isset($promo->id) ? 'Simpan Perubahan' : 'Buat Promo' }}
                    </button>
                </div>

            </div>
        </div>
    </form>

</div>

@push('scripts')
<script>
function toggleDiscountType() {
    const type = document.getElementById('discountType').value;
    const prefix = document.getElementById('discountPrefix');
    const maxField = document.getElementById('maxDiscountField');
    prefix.textContent = type === 'percent' ? '%' : 'Rp';
    maxField.style.display = type === 'percent' ? 'block' : 'none';
}

function previewBanner(input) {
    if (input.files && input.files[0]) {
        const preview = document.getElementById('bannerPreview');
        preview.src = URL.createObjectURL(input.files[0]);
        preview.classList.remove('hidden');
    }
}

// Init on load
toggleDiscountType();
</script>
@endpush
@endsection
