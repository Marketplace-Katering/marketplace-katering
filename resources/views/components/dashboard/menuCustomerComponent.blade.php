<header class="top-header">
    <div>
        <h1>Katalog Menu</h1>
        <p style="color: var(--text-muted); font-size: 14px;">Lihat semua daftar menu yang tersedia</p>
    </div>
</header>

<div class="menu-container">
    <div class="search-wrapper">
        <div class="search-bar">
            <i class="ri-search-line"></i>
            <input type="text" id="searchMenuGrid" placeholder="Cari menu favoritmu...">
        </div>
    </div>

    <div class="menu-grid" id="menuGrid">
        @forelse($menus as $menu)
            <div class="menu-card">
                <div class="card-image">
                    @if ($menu->photo)
                        <img src="{{ asset('storage/' . $menu->photo) }}" alt="{{ $menu->name }}">
                    @else
                        <img src="https://via.placeholder.com/300x200?text=No+Image" alt="No Image">
                    @endif
                    <div class="price-tag">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                </div>
                <a href="{{ route('customer.menu.detail', $menu->id) }}" class="menu-card">
                    <div class="card-content">
                        <h3>{{ $menu->name }}</h3>
                        <p>{{ Str::limit($menu->description, 60) }}</p>

                        <div class="card-actions">
                            <button type="button" class="btn-edit-small">
                                <i class="ri-shopping-cart-line"></i> Beli
                            </button>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="empty-state">Belum ada menu yang ditambahkan.</div>
        @endforelse
    </div>
</div>
