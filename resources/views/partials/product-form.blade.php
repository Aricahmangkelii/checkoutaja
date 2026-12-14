{{--
  Form produk bersama (admin & penjual).
  Variabel: $action, $method ('POST' | 'PUT'), $categories, $cancelUrl, $product (opsional)
--}}
@php
    $product = $product ?? null;
    $currentImage = $product ? optional($product->images->first())->image_url : null;
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="row g-3">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="col-md-6">
        <label class="form-label small fw-semibold">Nama Produk *</label>
        <input type="text" name="name" value="{{ old('name', $product?->name) }}" class="form-control" maxlength="255" placeholder="Contoh: Keripik Tempe Original" required>
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Kategori *</label>
        <select name="category_id" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ (string) old('category_id', $product?->category_id) === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label small fw-semibold">Harga (Rp) *</label>
        <input type="number" name="price" value="{{ old('price', $product ? (int) $product->price : null) }}" class="form-control" min="1" step="1" placeholder="25000" required>
    </div>
    <div class="col-md-3">
        <label class="form-label small fw-semibold">Stok *</label>
        <input type="number" name="stock" value="{{ old('stock', $product?->stock ?? 10) }}" class="form-control" min="0" step="1" required>
    </div>
    <div class="col-md-3">
        <label class="form-label small fw-semibold">Kota / Kabupaten</label>
        <input type="text" name="city" value="{{ old('city', $product?->city) }}" class="form-control" maxlength="100" placeholder="Contoh: Sleman">
    </div>
    <div class="col-md-3">
        <label class="form-label small fw-semibold">Provinsi</label>
        <input type="text" name="province" value="{{ old('province', $product?->province) }}" class="form-control" maxlength="100" placeholder="Contoh: DI Yogyakarta">
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">{{ $product ? 'Ganti Foto Produk (opsional)' : 'Foto Produk' }}</label>
        <input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp">
        <div class="form-text">JPG / PNG / WEBP, maksimal 2 MB.</div>
        @if($currentImage)
            <img src="{{ $currentImage }}" alt="Foto saat ini" class="rounded mt-2" style="width: 84px; height: 84px; object-fit: cover;">
        @endif
    </div>
    <div class="col-md-6">
        <label class="form-label small fw-semibold">Deskripsi Produk</label>
        <textarea name="description" rows="4" class="form-control" maxlength="5000" placeholder="Tulis detail produk...">{{ old('description', $product?->description) }}</textarea>
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $product?->is_active ?? true))>
            <label class="form-check-label" for="is_active">Produk aktif (tampil di katalog dan bisa dibeli)</label>
        </div>
    </div>
    <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-primary fw-semibold px-4">{{ $product ? 'Simpan Perubahan' : '+ Simpan Produk' }}</button>
        <a href="{{ $cancelUrl }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
