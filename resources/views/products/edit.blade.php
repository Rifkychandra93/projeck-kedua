<x-app-layout>
    <x-slot name="header">
        <div>
            <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.25rem;">
                <a href="{{ route('products.index') }}" style="color:var(--text-muted);font-size:0.875rem;text-decoration:none;display:flex;align-items:center;gap:0.25rem;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5M12 5l-7 7 7 7"/>
                    </svg>
                    Produk
                </a>
                <span style="color:var(--text-muted);">/</span>
                <span style="color:var(--text-secondary);font-size:0.875rem;">Edit Barang</span>
            </div>
            <h1 class="page-title">Edit Barang</h1>
            <p class="page-subtitle">Perbarui informasi produk: <strong style="color:var(--accent-hover);">{{ $product->name }}</strong></p>
        </div>
    </x-slot>

    <div class="main-content">
        <div style="max-width:680px;">
            <div class="card animate-in">
                <div class="card-header">
                    <div class="card-title">Detail Produk</div>
                </div>
                <div class="card-body">

                    <form action="{{ route('products.update', $product->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label class="form-label" for="name">Nama Barang</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control"
                                placeholder="Contoh: Laptop ASUS VivoBook"
                                value="{{ old('name', $product->name) }}"
                            >
                            @error('name')
                            <div class="form-error">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                            <div class="form-group">
                                <label class="form-label" for="price">Harga (Rp)</label>
                                <input
                                    type="number"
                                    id="price"
                                    name="price"
                                    class="form-control"
                                    placeholder="0"
                                    min="0"
                                    value="{{ old('price', $product->price) }}"
                                >
                                @error('price')
                                <div class="form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="stock">Stok</label>
                                <input
                                    type="number"
                                    id="stock"
                                    name="stock"
                                    class="form-control"
                                    placeholder="0"
                                    min="0"
                                    value="{{ old('stock', $product->stock) }}"
                                >
                                @error('stock')
                                <div class="form-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="description">Deskripsi <span style="font-weight:400;text-transform:none;color:var(--text-muted);">(opsional)</span></label>
                            <textarea
                                id="description"
                                name="description"
                                class="form-control"
                                placeholder="Masukkan deskripsi produk..."
                            >{{ old('description', $product->description) }}</textarea>
                            @error('description')
                            <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div style="display:flex;align-items:center;gap:0.75rem;padding-top:0.5rem;">
                            <button type="submit" class="btn btn-primary">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="20 6 9 12 4 10"/>
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                </svg>
                                Simpan Perubahan
                            </button>
                            <a href="{{ route('products.index') }}" class="btn btn-ghost">
                                Batal
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>