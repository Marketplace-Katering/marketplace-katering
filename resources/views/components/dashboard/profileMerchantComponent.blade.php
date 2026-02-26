<header class="top-header">
    <h1>Pengaturan Profil Toko</h1>
</header>

<div class="profile-section">
    <div class="profile-banner">
        <div class="avatar-box">
            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
        </div>
        <div class="banner-text">
            <h2>{{ $profile->company_name ?? 'Nama Perusahaan' }}</h2>
            <p>Kelola informasi bisnis Anda</p>
        </div>
    </div>

    <div class="profile-card-form">
        <form action="{{ route('merchant.profile.update') }}" method="POST">
            @csrf

            <div class="form-grid">

                <!-- Nama Perusahaan -->
                <div class="input-group">
                    <label>Nama Perusahaan</label>
                    <input type="text" name="company_name"
                        value="{{ old('company_name', $profile->company_name ?? '') }}" required>
                </div>

                <!-- Nomor Telepon -->
                <div class="input-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="phone"
                        value="{{ old('phone', $profile->phone ?? '') }}" required>
                </div>

                <!-- Alamat -->
                <div class="input-group" style="grid-column: span 2;">
                    <label>Alamat Lengkap</label>
                    <textarea name="address" rows="3" required>{{ old('address', $profile->address ?? '') }}</textarea>
                </div>

                <!-- Deskripsi -->
                <div class="input-group" style="grid-column: span 2;">
                    <label>Deskripsi Toko</label>
                    <textarea name="description" rows="4">{{ old('description', $profile->description ?? '') }}</textarea>
                </div>

            </div>

            <div class="form-footer">
                <button type="reset" class="btn-outline">Batal</button>
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>