<header class="top-header">
    <div>
        <h1>Daftar Menu</h1>
        <p style="color: var(--text-muted); font-size: 14px;">Kelola data menu restoran Anda</p>
    </div>
    <button class="btn-primary" style="width: auto; padding: 10px 20px;">
        <i class="ri-add-line"></i> Tambah Menu
    </button>
</header>

<div class="table-container">
    <div class="table-tools">
        <div class="search-bar">
            <i class="ri-search-line"></i>
            <input type="text" placeholder="Cari menu...">
        </div>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Photo</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Created At</th>
                <th>Updated At</th>
                <th style="text-align: center;">Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <div class="menu-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=100" alt="Menu">
                    </div>
                </td>
                <td><strong>Salmon Salad</strong></td>
                <td><span class="text-truncate">Fresh salmon with organic greens...</span></td>
                <td><span class="price-badge">Rp 45.000</span></td>
                <td><small>24 Feb 2026</small></td>
                <td><small>26 Feb 2026</small></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon edit"><i class="ri-pencil-line"></i></button>
                        <button class="btn-icon delete"><i class="ri-delete-bin-line"></i></button>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="menu-img-wrapper">
                        <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7bb7445?w=100" alt="Menu">
                    </div>
                </td>
                <td><strong>Fluffy Pancakes</strong></td>
                <td><span class="text-truncate">Classic pancakes with maple syrup...</span></td>
                <td><span class="price-badge">Rp 32.000</span></td>
                <td><small>20 Feb 2026</small></td>
                <td><small>22 Feb 2026</small></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon edit"><i class="ri-pencil-line"></i></button>
                        <button class="btn-icon delete"><i class="ri-delete-bin-line"></i></button>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>
