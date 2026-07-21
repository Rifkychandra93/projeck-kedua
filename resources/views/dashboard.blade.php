<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Selamat datang kembali, {{ Auth::user()->name }}! </p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah Produk
        </a>
    </x-slot>

    <div class="main-content">

        @if(session('success'))
        <div class="alert alert-success animate-in">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="20 6 9 12 4 10"/><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            </svg>
            {{ session('success') }}
        </div>
        @endif

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin-bottom:2rem;">
            <div class="stat-card animate-in">
                <div class="stat-icon" style="background:var(--accent-light);color:var(--accent-hover);"></div>
                <div class="stat-value">{{ App\Models\Product::count() }}</div>
                <div class="stat-label">Total Jenis Produk</div>
            </div>
            <div class="stat-card animate-in" style="animation-delay:0.05s;">
                <div class="stat-icon" style="background:var(--success-light);color:var(--success);"></div>
                <div class="stat-value">{{ App\Models\Product::sum('stock') }}</div>
                <div class="stat-label">Total Stok Tersedia</div>
            </div>
            <div class="stat-card animate-in" style="animation-delay:0.1s;">
                <div class="stat-icon" style="background:var(--warning-light);color:var(--warning);"></div>
                <div class="stat-value" style="font-size:1.25rem;">
                    Rp {{ number_format(App\Models\Product::sum(\DB::raw('price * stock')), 0, ',', '.') }}
                </div>
                <div class="stat-label">Estimasi Nilai Stok</div>
            </div>
        </div>

        <div class="card animate-in" style="animation-delay:0.15s;">
            <div class="card-header">
                <div>
                    <div class="card-title">Produk Terbaru</div>
                    <div style="font-size:0.8125rem;color:var(--text-muted);margin-top:0.2rem;">Daftar produk yang baru ditambahkan</div>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">
                    Lihat Semua
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(App\Models\Product::latest()->take(5)->get() as $product)
                        <tr>
                            <td>
                                <div class="product-name">{{ $product->name }}</div>
                                @if($product->description)
                                <div class="product-desc">{{ $product->description }}</div>
                                @endif
                            </td>
                            <td class="price-cell">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="stock-cell">
                                @if($product->stock > 10)
                                    <span class="badge badge-success">{{ $product->stock }}</span>
                                @elseif($product->stock > 0)
                                    <span class="badge badge-warning">{{ $product->stock }}</span>
                                @else
                                    <span class="badge badge-danger">Habis</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-ghost btn-sm">Edit</a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <div class="empty-icon"></div>
                                    <div class="empty-title">Belum ada produk</div>
                                    <div class="empty-text">Tambahkan produk pertama Anda sekarang</div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
