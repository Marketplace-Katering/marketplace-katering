<div class="auth-container register-mode">
    <div class="auth-card">
        <div class="auth-header">
            <div class="logo-circle"></div>
            <h1>Buat Akun Customer</h1>
            <p>Mulai perjalanan bisnis katering Anda</p>
        </div>

        <form method="POST" action="{{ route('customer.register') }}">
            @csrf

            <div class="form-grid">

                <div class="input-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama Anda" required>
                    @error('name')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
                        required>
                    @error('email')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="input-group">
                    <label>Kata Sandi</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                    @error('password')
                        <small style="color:red">{{ $message }}</small>
                    @enderror
                </div>

                <div class="input-group">
                    <label>Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" placeholder="••••••••" required>
                </div>

            </div>

            <button type="submit" class="btn-primary">
                Daftar Sekarang
            </button>
        </form>

        <div class="auth-footer">
            <p>Sudah punya akun?
                <a href="{{ url('/login') }}">
                    Masuk di sini
                </a>
            </p>
        </div>
    </div>
</div>
