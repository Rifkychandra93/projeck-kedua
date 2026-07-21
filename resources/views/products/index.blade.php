<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Data Barang</h1>
            <p class="page-subtitle">Kelola seluruh produk dan inventaris Anda</p>
        </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                    <button type="submit">
                        Keluar
                    </button>
            </form>
    </x-slot>

    <div class="main-content">

        <a href="{{ route('products.create') }}" class="btn btn-primary mb-4">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah Barang
        </a>

        @if(session('success'))
        <div class="alert alert-success animate-in">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            {{ session('success') }}
        </div>
        @endif

        <div class="card animate-in">
            <div class="card-header">
                <div>
                    <div class="card-title">Semua Produk</div>
                    <div style="font-size:0.8125rem;color:var(--text-muted);margin-top:0.2rem;">
                        {{ $products->count() }} produk ditemukan
                    </div>
                </div>
            </div>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $index => $product)
                        <tr>
                            <td style="color:var(--text-muted);font-size:0.8125rem;">{{ $index + 1 }}</td>
                            <td>
                                <div class="product-name">{{ $product->name }}</div>
                            </td>
                            <td class="price-cell">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>
                                @if($product->stock > 10)
                                    <span class="badge badge-success">{{ $product->stock }} unit</span>
                                @elseif($product->stock > 0)
                                    <span class="badge badge-warning">{{ $product->stock }} unit</span>
                                @else
                                    <span class="badge badge-danger">Habis</span>
                                @endif
                            </td>
                            <td>
                                <span style="font-size:0.875rem;color:var(--text-muted);display:block;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    {{ $product->description ?: '-' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-secondary btn-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus produk ini?')" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-title">Belum ada produk</div>
                                    <div class="empty-text">Mulai dengan menambahkan produk pertama Anda</div>
                                    <a href="{{ route('products.create') }}" class="btn btn-primary" style="margin-top:1.25rem;display:inline-flex;">
                                        Tambah Produk Pertama
                                    </a>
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