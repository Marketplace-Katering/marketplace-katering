@php use Illuminate\Support\Str; @endphp

<header class="top-header">
    <div>
        <h1>Daftar Menu</h1>
        <p style="color: var(--text-muted); font-size: 14px;">
            Kelola data menu restoran Anda
        </p>
    </div>

    <button class="btn-primary" style="width: auto; padding: 10px 20px;" onclick="openAddModal()">
        <i class="ri-add-line"></i> Tambah Menu
    </button>
</header>

<div class="table-container">
    <div class="table-tools">
        <div class="search-bar">
            <i class="ri-search-line"></i>
            <input type="text" id="searchMenu" placeholder="Cari menu...">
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

        <tbody id="menuTable">
            @forelse($menus as $menu)
                <tr>
                    <td>
                        <div class="menu-img-wrapper">
                            @if ($menu->photo)
                                <img src="{{ asset('storage/' . $menu->photo) }}" width="60">
                            @else
                                <img src="https://via.placeholder.com/60">
                            @endif
                        </div>
                    </td>

                    <td><strong>{{ $menu->name }}</strong></td>

                    <td>
                        <span class="text-truncate">
                            {{ Str::limit($menu->description, 40) }}
                        </span>
                    </td>

                    <td>
                        <span class="price-badge">
                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                        </span>
                    </td>

                    <td>
                        <small>{{ $menu->created_at->format('d M Y') }}</small>
                    </td>

                    <td>
                        <small>{{ $menu->updated_at->format('d M Y') }}</small>
                    </td>

                    <td>
                        <div class="action-buttons">
                            <button class="btn-icon edit"
                                onclick="openEditModal('{{ $menu->id }}', '{{ $menu->name }}', '{{ $menu->price }}', '{{ $menu->description }}', '{{ $menu->photo }}')">
                                <i class="ri-pencil-line"></i>
                            </button>

                            <!-- Delete -->
                            <form action="{{ route('merchant.menu.delete', $menu->id) }}" method="POST"
                                onsubmit="return confirmDelete(event)">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-icon delete">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">
                        Belum ada menu
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- ========================= --}}
{{-- MODAL TAMBAH MENU --}}
{{-- ========================= --}}

<div class="modal-overlay" id="modalAddMenu">
    <div class="modal-card">

        <div class="modal-header">
            <h2>Tambah Menu Baru</h2>
            <button type="button" class="btn-close" id="btnCloseModal" onclick="closeModal()">
                <i class="ri-close-line"></i>
            </button>
        </div>

        <form action="{{ route('merchant.menu.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="modal-body">

                <div class="form-grid">

                    <div class="input-group">
                        <label>Nama Menu</label>
                        <input type="text" name="name" placeholder="Nasi Goreng" required>
                    </div>

                    <div class="input-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="price" placeholder="25000" required>
                    </div>

                </div>

                <div class="input-group">
                    <label for="menuPhoto">Foto Menu</label>
                    <div class="file-input-wrapper" id="dropArea">
                        <i class="ri-image-add-line" id="uploadIcon"></i>
                        <span id="fileName">Pilih foto menu</span> <input type="file" name="photo" id="menuPhoto"
                            accept="image/*">
                    </div>
                </div>

                <div class="input-group">
                    <label>Deskripsi</label>
                    <textarea name="description" placeholder="Jelaskan detail menu..."></textarea>
                </div>

            </div>

            <div class="modal-footer">
                <button type="submit" class="btn-primary" style="width: auto; padding: 12px 30px;">
                    Simpan Menu
                </button>
            </div>
        </form>

    </div>
</div>

{{-- ========================= --}}
{{-- MODAL EDIT MENU --}}
{{-- ========================= --}}

<div class="modal-overlay" id="modalEditMenu">
    <div class="modal-card">

        <div class="modal-header">
            <h2>Edit Menu</h2>
            <button type="button" class="btn-close" onclick="closeModal()">
                <i class="ri-close-line"></i>
            </button>
        </div>

        <form id="formEditMenu" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="modal-body">

                <div class="form-grid">
                    <div class="input-group">
                        <label>Nama Menu</label>
                        <input type="text" name="name" id="editName" required>
                    </div>

                    <div class="input-group">
                        <label>Harga (Rp)</label>
                        <input type="number" name="price" id="editPrice" required>
                    </div>
                </div>

                <div class="input-group ">
                    <label>Foto Saat Ini</label>
                    <div id="previewPhoto" style="margin-bottom:10px;"></div>
                    <div class="file-input-wrapper" id="dropArea">
                        <i class="ri-image-add-line" id="uploadIcon"></i>
                        <span id="fileName">Pilih foto menu</span> <input type="file" name="photo"
                            id="menuPhoto" accept="image/*">
                    </div>

                </div>

                <div class="input-group">
                    <label>Deskripsi</label>
                    <textarea name="description" id="editDescription"></textarea>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn-outline" onclick="closeModal()">
                    Batal
                </button>

                <button type="submit" class="btn-primary" style="width: auto; padding: 12px 30px;">
                    Update Menu
                </button>
            </div>

        </form>
    </div>
</div>
