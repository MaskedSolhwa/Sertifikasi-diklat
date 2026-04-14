<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — RS Hermina Ciputat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --green-900: #1a4731; --green-700: #2a7050; --green-600: #2e8b57;
            --green-100: #e8f5ee; --gold: #f0b429;
            --gray-50: #f9fafb; --gray-100: #f3f4f6; --gray-300: #d1d5db;
            --gray-500: #6b7280; --gray-700: #374151; --gray-900: #111827;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--gray-100); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .register-card {
            background: white; border-radius: 20px; padding: 40px;
            width: 100%; max-width: 560px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            animation: slideUp 0.4s ease;
        }
        @keyframes slideUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
        .register-header { text-align: center; margin-bottom: 28px; }
        .register-header img { width: 64px; height: 64px; border-radius: 50%; object-fit: contain; background: white; padding: 4px; margin-bottom: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.12); }
        .register-title { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; color: var(--gray-900); margin-bottom: 4px; }
        .register-sub { font-size: 0.84rem; color: var(--gray-500); }
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 0.8rem; font-weight: 600; color: var(--gray-700); margin-bottom: 6px; }
        .form-input { width: 100%; padding: 11px 13px; border: 1.5px solid var(--gray-300); border-radius: 9px; font-size: 0.88rem; font-family: inherit; outline: none; transition: border-color 0.2s, box-shadow 0.2s; }
        .form-input:focus { border-color: var(--green-600); box-shadow: 0 0 0 3px rgba(46,139,87,0.12); }
        .form-input.is-invalid { border-color: #ef4444; }
        .invalid-feedback { font-size: 0.75rem; color: #ef4444; margin-top: 4px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .btn-register {
            width: 100%; padding: 13px; background: linear-gradient(135deg, var(--green-700), var(--green-600));
            color: white; border: none; border-radius: 10px; font-size: 0.93rem; font-weight: 700;
            font-family: inherit; cursor: pointer; transition: transform 0.15s, box-shadow 0.2s;
            box-shadow: 0 4px 14px rgba(46,139,87,0.3); margin-top: 6px;
        }
        .btn-register:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(46,139,87,0.4); }
        .login-link { text-align: center; font-size: 0.84rem; color: var(--gray-500); margin-top: 18px; }
        .login-link a { color: var(--green-600); font-weight: 700; text-decoration: none; }
        .login-link a:hover { text-decoration: underline; }
        .alert-error { padding: 12px 14px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; font-size: 0.83rem; color: #b91c1c; margin-bottom: 16px; }
        @media (max-width: 480px) { .form-grid { grid-template-columns: 1fr; } .register-card { padding: 28px 22px; } }
    </style>
</head>
<body>
<div class="register-card">
    <div class="register-header">
        <img src="{{ asset('images/logo.jpg') }}" alt="Logo RS Hermina">
        <h1 class="register-title">Buat Akun Baru</h1>
        <p class="register-sub">RS Hermina Ciputat — Sistem Diklat & Sertifikasi</p>
    </div>

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <div>⚠ {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <div class="form-group">
            <label class="form-label">Nama Lengkap *</label>
            <input type="text" name="name" class="form-input @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Dr. Nama Lengkap" required autofocus>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-input @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="email@hermina-ciputat.com" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">No. Telepon *</label>
                <input type="text" name="phone" class="form-input @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" required>
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Unit / Departemen *</label>
                <select name="department_id" class="form-input @error('department_id') is-invalid @enderror" required>
                    <option value="">— Pilih Unit —</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
                @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Jabatan *</label>
                <input type="text" name="position" class="form-input @error('position') is-invalid @enderror" value="{{ old('position') }}" placeholder="Perawat / Dokter / dll" required>
                @error('position')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">Password * <span style="color:var(--gray-500);font-weight:400;">(min. 8 karakter)</span></label>
                <input type="password" name="password" class="form-input @error('password') is-invalid @enderror" placeholder="Buat password" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Password *</label>
                <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password" required>
            </div>
        </div>

        <button type="submit" class="btn-register">✓ &nbsp;Daftar Sekarang</button>
    </form>

    <p class="login-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
</div>
</body>
</html>
