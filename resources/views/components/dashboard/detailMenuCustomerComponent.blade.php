<header class="top-header">
    <div class="header-left">
        <button class="btn-back" onclick="history.back()">
            <i class="ri-arrow-left-line"></i>
        </button>
        <h1>Detail Menu</h1>
    </div>
</header>

<div class="detail-container">
    <div class="detail-visual">
        <div class="main-image-card">
            @if ($menu->photo)
                <img src="{{ asset('storage/' . $menu->photo) }}" alt="{{ $menu->name }}">
            @else
                <img src="https://via.placeholder.com/600x400?text=No+Image" alt="No Image">
            @endif
        </div>
    </div>

    <div class="detail-info-card">
        <div class="info-header">
            <span class="category-tag">Main Course</span>
            <h2 class="menu-title">{{ $menu->name }}</h2>
            <div class="price-display">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
        </div>

        <div class="info-body">
            <h3>Deskripsi</h3>
            <p class="description-text">
                {{ $menu->description ?? 'Tidak ada deskripsi untuk menu ini.' }}
            </p>
            <div class="merchant-card">
                <h3>Informasi Merchant</h3>

                <div class="merchant-info">
                    <div class="merchant-item">
                        <i class="ri-store-2-line"></i>
                        <div>
                            <span>Nama Merchant</span>
                            <strong>{{ $menu->merchant->company_name }}</strong>
                        </div>
                    </div>

                    <div class="merchant-item">
                        <i class="ri-map-pin-line"></i>
                        <div>
                            <span>Alamat</span>
                            <strong>{{ $menu->merchant->address ?? '-' }}</strong>
                        </div>
                    </div>

                    <div class="merchant-item">
                        <i class="ri-phone-line"></i>
                        <div>
                            <span>No. Telepon</span>
                            <strong>{{ $menu->merchant->phone ?? '-' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
            <form action="{{ route('order.store') }}" method="POST" class="order-form">
                @csrf

                <input type="hidden" name="menu_id" value="{{ $menu->id }}">

                <div class="order-grid">

                    <div class="input-group">
                        <label>Jumlah Porsi</label>
                        <input type="number" name="quantity" id="quantity" min="1" value="1" required>
                    </div>

                    <div class="input-group">
                        <label>Tanggal Pengiriman</label>
                        <input type="date" name="delivery_date" min="{{ date('Y-m-d') }}" required>
                    </div>

                </div>

                <div class="total-display">
                    Total:
                    <strong id="totalPrice">
                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                    </strong>
                </div>

                <button type="submit" class="btn-order">
                    <i class="ri-shopping-cart-2-line"></i> Order Sekarang
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const price = {{ $menu->price }};
        const quantityInput = document.getElementById('quantity');
        const totalDisplay = document.getElementById('totalPrice');

        quantityInput.addEventListener('input', function() {
            let total = price * this.value;
            totalDisplay.innerText = "Rp " + total.toLocaleString('id-ID');
        });

    });
</script>
