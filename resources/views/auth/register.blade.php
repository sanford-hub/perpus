@extends('layouts.app')

@section('content')
    <div style="max-width: 900px; margin: 0 auto;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center; min-height: 600px;">
            <div>
                <p style="color: var(--brand); font-size: 0.9rem; letter-spacing: 0.15em; text-transform: uppercase; margin: 0 0 1rem; font-weight: 700;">✨ Bergabunglah Sekarang</p>
                <h1 style="margin: 0 0 1.5rem; font-size: clamp(2rem, 4vw, 3rem); line-height: 1.2;">Buat akun baru Anda</h1>
                <p style="color: var(--text-secondary); font-size: 1.1rem; line-height: 1.8; margin-bottom: 2rem;">Daftar sekarang dan nikmati akses penuh ke perpustakaan digital dengan ribuan pilihan buku terbaik.</p>
                <div style="display: flex; gap: 1rem; flex-direction: column;">
                    <div style="display: flex; align-items: center; gap: 1rem; color: var(--text-secondary);">
                        <span style="font-size: 1.5rem;">🎯</span>
                        <span>Akses instant ke semua koleksi</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem; color: var(--text-secondary);">
                        <span style="font-size: 1.5rem;">💡</span>
                        <span>Rekomendasi personal untuk Anda</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem; color: var(--text-secondary);">
                        <span style="font-size: 1.5rem;">🚀</span>
                        <span>Proses pendaftaran cepat dan mudah</span>
                    </div>
                </div>
            </div>
            <div class="card" style="padding: 2.5rem; border-radius: 20px;">
                <h2 style="margin: 0 0 2rem; font-size: 1.8rem; background: linear-gradient(135deg, var(--brand), var(--text)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Daftar</h2>
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="name">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required class="input @error('name') error @enderror" placeholder="Masukkan nama Anda">
                        @error('name')
                            <small style="color: var(--danger); margin-top: 0.5rem; display: block;">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required class="input @error('email') error @enderror" placeholder="nama@example.com">
                        @error('email')
                            <small style="color: var(--danger); margin-top: 0.5rem; display: block;">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password">Kata Sandi</label>
                        <input id="password" type="password" name="password" required class="input @error('password') error @enderror" placeholder="Minimal 8 karakter">
                        @error('password')
                            <small style="color: var(--danger); margin-top: 0.5rem; display: block;">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required class="input @error('password_confirmation') error @enderror" placeholder="Ulangi kata sandi">
                        @error('password_confirmation')
                            <small style="color: var(--danger); margin-top: 0.5rem; display: block;">{{ $message }}</small>
                        @enderror
                    </div>
                    <button type="submit" class="btn" style="width: 100%; margin-bottom: 1rem;">Daftar Sekarang</button>
                </form>
                <p style="text-align: center; color: var(--text-secondary); margin: 1rem 0;">Sudah punya akun? <a href="{{ route('login') }}" style="color: var(--brand); font-weight: 600; transition: opacity 0.3s ease;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">Masuk di sini</a></p>
            </div>
        </div>
    </div>
    <style>
        @media (max-width: 900px) {
            div[style*="grid-template-columns"] {
                grid-template-columns: 1fr !important;
                gap: 2rem !important;
            }
        }
    </style>
@endsection
