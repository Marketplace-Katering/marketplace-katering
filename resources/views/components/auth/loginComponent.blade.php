<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <div class="logo-circle"></div>
            <h1>Selamat Datang</h1>
            <p>Silakan masuk ke akun Anda</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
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

            <button type="submit" class="btn-primary">
                Masuk Sekarang
            </button>
        </form>
    </div>
</div>
