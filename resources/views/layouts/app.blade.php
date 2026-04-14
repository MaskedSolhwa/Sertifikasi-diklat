<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Diklat') — RS Hermina Ciputat</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --green-900:#1a4731; --green-800:#1e5c3e; --green-700:#2a7050;
            --green-600:#2e8b57; --green-500:#3aaa6e; --green-100:#e8f5ee;
            --gold:#f0b429; --gold-light:#fef3c7;
            --orange-light:#fff3e0; --red:#dc2626; --red-light:#fef2f2;
            --gray-50:#f9fafb; --gray-100:#f3f4f6; --gray-200:#e5e7eb;
            --gray-300:#d1d5db; --gray-400:#9ca3af; --gray-500:#6b7280;
            --gray-600:#4b5563; --gray-700:#374151; --gray-800:#1f2937; --gray-900:#111827;
            --sw:260px;
        }
        body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--gray-100); color:var(--gray-800); min-height:100vh; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed; top:0; left:0; width:var(--sw);
            height: 100vh; background:var(--green-900);
            display: flex; flex-direction:column; z-index:100;
            overflow: hidden;
        }
        .sb-logo {
            padding:16px 14px; border-bottom:1px solid rgba(255,255,255,0.08);
            display:flex; align-items:center; gap:10px; flex-shrink:0;
        }
        .sb-logo img { width:40px;height:40px;border-radius:50%;background:white;object-fit:contain;padding:3px;flex-shrink:0; }
        .sb-logo-name { font-family:'Playfair Display',serif;font-size:0.86rem;font-weight:700;color:white;line-height:1.3; }
        .sb-logo-sub { font-size:0.62rem;color:rgba(255,255,255,0.38);font-weight:500;text-transform:uppercase;letter-spacing:0.08em; }

        .sb-nav { padding:12px 10px; flex:1; overflow-y:auto; }
        .sb-section { font-size:0.6rem;font-weight:700;color:rgba(255,255,255,0.28);text-transform:uppercase;letter-spacing:0.15em;padding:8px 10px 4px; }
        .sb-link {
            display:flex; align-items:center; gap:8px; padding:9px 10px;
            border-radius:8px; color:rgba(255,255,255,0.6); text-decoration:none;
            font-size:0.83rem; font-weight:500; margin-bottom:2px; transition:all 0.15s;
        }
        .sb-link:hover { background:rgba(255,255,255,0.09); color:white; }
        .sb-link.active { background:rgba(255,255,255,0.1); color:white; border-left:3px solid var(--gold); padding-left:7px; }
        .sb-icon { width:27px;height:27px;border-radius:7px;background:rgba(255,255,255,0.08);display:flex;align-items:center;justify-content:center;font-size:0.88rem;flex-shrink:0; }
        .sb-link.active .sb-icon { background:rgba(240,180,41,0.18); }

        /* ===== LOGOUT AREA ===== */
        .sb-footer {
            flex-shrink: 0;
            border-top: 1px solid rgba(255,255,255,0.08);
            padding: 12px 10px;
            background: rgba(0,0,0,0.15);
        }
        .sb-user {
            display:flex; align-items:center; gap:9px;
            padding:9px 10px; border-radius:8px; background:rgba(255,255,255,0.07);
            margin-bottom:8px;
        }
        .sb-avatar {
            width:32px; height:32px; border-radius:50%; flex-shrink:0;
            background:linear-gradient(135deg,var(--green-500),var(--gold));
            display:flex; align-items:center; justify-content:center;
            font-size:0.78rem; font-weight:800; color:white; text-transform:uppercase;
        }
        .sb-uname { font-size:0.79rem;font-weight:700;color:white;white-space:nowrap;overflow:hidden;text-overflow:ellipsis; }
        .sb-urole { font-size:0.65rem;color:rgba(255,255,255,0.36); }
        .sb-logout-btn {
            width:100%; padding:9px; cursor:pointer;
            background:rgba(220,38,38,0.18); color:#fca5a5;
            border:1px solid rgba(220,38,38,0.3); border-radius:8px;
            font-size:0.83rem; font-weight:600; font-family:inherit;
            display:flex; align-items:center; justify-content:center; gap:7px;
            transition:all 0.18s; text-align:center;
        }
        .sb-logout-btn:hover { background:rgba(220,38,38,0.32); }

        /* ===== MAIN ===== */
        .main { margin-left:var(--sw); min-height:100vh; display:flex; flex-direction:column; }
        .topbar {
            height:62px; background:white; border-bottom:1px solid var(--gray-200);
            display:flex; align-items:center; justify-content:space-between;
            padding:0 24px; position:sticky; top:0; z-index:50;
        }
        .topbar-title { font-size:1.03rem;font-weight:700;color:var(--gray-900); }
        .topbar-crumb { font-size:0.74rem;color:var(--gray-400); }
        .topbar-date { font-size:0.78rem;color:var(--gray-500);background:var(--gray-100);padding:5px 11px;border-radius:7px; }
        .page-body { padding:24px; flex:1; }

        /* ===== COMPONENTS ===== */
        .card { background:white;border-radius:14px;border:1px solid var(--gray-200);overflow:hidden; }
        .card-header { padding:15px 20px;border-bottom:1px solid var(--gray-100);display:flex;align-items:center;justify-content:space-between;gap:12px; }
        .card-title { font-size:0.92rem;font-weight:700;color:var(--gray-900); }
        .card-body { padding:20px; }
        .stat-grid { display:grid;grid-template-columns:repeat(auto-fit,minmax(168px,1fr));gap:14px;margin-bottom:20px; }
        .stat-card { background:white;border-radius:13px;padding:17px;border:1px solid var(--gray-200);transition:transform 0.2s,box-shadow 0.2s; }
        .stat-card:hover { transform:translateY(-2px);box-shadow:0 8px 22px rgba(0,0,0,0.07); }
        .stat-icon { width:38px;height:38px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:1.05rem;margin-bottom:10px; }
        .stat-icon.green{background:var(--green-100);} .stat-icon.yellow{background:var(--gold-light);} .stat-icon.orange{background:var(--orange-light);} .stat-icon.red{background:var(--red-light);} .stat-icon.blue{background:#eff6ff;}
        .stat-number { font-size:1.85rem;font-weight:800;color:var(--gray-900);line-height:1;margin-bottom:4px; }
        .stat-label { font-size:0.72rem;font-weight:600;color:var(--gray-500);text-transform:uppercase;letter-spacing:0.06em; }
        .badge { display:inline-flex;align-items:center;padding:3px 8px;border-radius:50px;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.04em; }
        .badge-aman{background:var(--green-100);color:var(--green-700);} .badge-peringatan{background:var(--gold-light);color:#a16207;} .badge-mendesak{background:var(--orange-light);color:#c2410c;} .badge-kadaluarsa{background:var(--red-light);color:var(--red);} .badge-aktif{background:var(--green-100);color:var(--green-700);} .badge-resign{background:var(--red-light);color:var(--red);} .badge-cuti{background:#faf5ff;color:#7c3aed;}
        .table-wrapper { overflow-x:auto; }
        table { width:100%;border-collapse:collapse; }
        thead th { background:var(--gray-50);padding:10px 13px;text-align:left;font-size:0.71rem;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:0.07em;border-bottom:2px solid var(--gray-200);white-space:nowrap; }
        tbody td { padding:12px 13px;border-bottom:1px solid var(--gray-100);font-size:0.84rem;color:var(--gray-700);vertical-align:middle; }
        tbody tr:hover td { background:var(--gray-50); }
        tbody tr:last-child td { border-bottom:none; }
        .btn { display:inline-flex;align-items:center;gap:5px;padding:8px 14px;border-radius:8px;font-size:0.82rem;font-weight:600;font-family:inherit;cursor:pointer;border:none;transition:all 0.15s;text-decoration:none;white-space:nowrap; }
        .btn-primary{background:var(--green-600);color:white;} .btn-primary:hover{background:var(--green-700);}
        .btn-secondary{background:var(--gray-100);color:var(--gray-700);border:1px solid var(--gray-200);} .btn-secondary:hover{background:var(--gray-200);}
        .btn-danger{background:var(--red-light);color:var(--red);} .btn-danger:hover{background:#fee2e2;}
        .btn-gold{background:var(--gold);color:white;} .btn-gold:hover{filter:brightness(0.92);}
        .btn-sm { padding:5px 10px;font-size:0.76rem; }
        .form-control { width:100%;padding:9px 12px;border:1.5px solid var(--gray-300);border-radius:8px;font-size:0.85rem;font-family:inherit;color:var(--gray-800);background:white;outline:none;transition:border-color 0.15s,box-shadow 0.15s; }
        .form-control:focus { border-color:var(--green-600);box-shadow:0 0 0 3px rgba(46,139,87,0.1); }
        .form-label { display:block;font-size:0.78rem;font-weight:600;color:var(--gray-700);margin-bottom:5px; }
        .form-group { margin-bottom:15px; }
        .alert-flash { padding:11px 15px;border-radius:9px;font-size:0.83rem;margin-bottom:16px;display:flex;align-items:center;gap:9px; }
        .alert-flash.success { background:var(--green-100);border:1px solid #bbf7d0;color:var(--green-700); }
        .alert-flash.error { background:var(--red-light);border:1px solid #fecaca;color:#b91c1c; }
        .modal-overlay { position:fixed;inset:0;background:rgba(0,0,0,0.5);backdrop-filter:blur(3px);z-index:200;display:flex;align-items:center;justify-content:center;padding:20px;opacity:0;visibility:hidden;transition:all 0.22s; }
        .modal-overlay.active { opacity:1;visibility:visible; }
        .modal { background:white;border-radius:15px;width:100%;max-width:520px;max-height:90vh;overflow-y:auto;transform:scale(0.94) translateY(8px);transition:transform 0.22s;box-shadow:0 24px 56px rgba(0,0,0,0.18); }
        .modal-overlay.active .modal { transform:scale(1) translateY(0); }
        .modal-header { padding:18px 22px 14px;border-bottom:1px solid var(--gray-100);display:flex;align-items:center;justify-content:space-between; }
        .modal-title { font-size:0.96rem;font-weight:700;color:var(--gray-900); }
        .modal-close { background:none;border:none;font-size:1.2rem;cursor:pointer;color:var(--gray-400);padding:4px;border-radius:6px;line-height:1; }
        .modal-close:hover { background:var(--gray-100);color:var(--gray-700); }
        .modal-body { padding:18px 22px; }
        .modal-footer { padding:14px 22px;border-top:1px solid var(--gray-100);display:flex;justify-content:flex-end;gap:9px; }
        .progress-bar { height:5px;background:var(--gray-100);border-radius:50px;overflow:hidden; }
        .progress-fill { height:100%;border-radius:50px;transition:width 0.5s; }
        .empty-state { text-align:center;padding:48px 20px;color:var(--gray-400); }
        .empty-state-icon { font-size:2.6rem;margin-bottom:10px;opacity:0.42; }
        .empty-state-title { font-size:0.93rem;font-weight:700;color:var(--gray-500);margin-bottom:5px; }
        .empty-state-desc { font-size:0.81rem; }

        .mobile-btn { display:none;background:none;border:none;font-size:1.3rem;cursor:pointer;padding:6px;color:var(--gray-700); }
        @media(max-width:768px){
            .sidebar{transform:translateX(-100%);} .sidebar.open{transform:translateX(0);}
            .main{margin-left:0;} .mobile-btn{display:flex;} .page-body{padding:14px;}
            .stat-grid{grid-template-columns:1fr 1fr;}
        }
        ::-webkit-scrollbar{width:4px;height:4px;} ::-webkit-scrollbar-thumb{background:var(--gray-300);border-radius:10px;}
    </style>
    @stack('styles')
</head>
<body>

{{-- ===== SIDEBAR ===== --}}
<aside class="sidebar" id="sidebar">
    <div class="sb-logo">
        <img src="{{ asset('images/logo.jpg') }}" alt="RS Hermina">
        <div>
            <div class="sb-logo-name">RS Hermina Ciputat</div>
            <div class="sb-logo-sub">Sistem Diklat</div>
        </div>
    </div>

    <nav class="sb-nav">
        @php $role = auth()->user()->role ?? ''; @endphp

        @if($role === 'hrd_admin')
            <div class="sb-section">Utama</div>
            <a href="{{ route('dashboard') }}" class="sb-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="sb-icon">📊</span> Dashboard
            </a>
            <div class="sb-section">Manajemen</div>
            <a href="{{ route('employees.index') }}" class="sb-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                <span class="sb-icon">👥</span> Data Karyawan
            </a>
            <a href="{{ route('certifications.index') }}" class="sb-link {{ request()->routeIs('certifications.index') ? 'active' : '' }}">
                <span class="sb-icon">🎓</span> Sertifikasi
            </a>
            <a href="{{ route('calendar.index') }}" class="sb-link {{ request()->routeIs('calendar.index') ? 'active' : '' }}">
                <span class="sb-icon">📅</span> Kalender
            </a>
            <div class="sb-section">Diklat & Karir</div>
            <a href="{{ route('training.index') }}" class="sb-link {{ request()->routeIs('training.index') ? 'active' : '' }}">
                <span class="sb-icon">📚</span> Jenjang Diklat
            </a>
            <a href="{{ route('upload.index') }}" class="sb-link {{ request()->routeIs('upload.*') ? 'active' : '' }}">
                <span class="sb-icon">📤</span> Upload Data
            </a>
            <div class="sb-section">Sistem</div>
            <a href="{{ route('notification.settings') }}" class="sb-link {{ request()->routeIs('notification.*') ? 'active' : '' }}">
                <span class="sb-icon">🔔</span> Notifikasi
            </a>
        @else
            <div class="sb-section">Menu Saya</div>
            <a href="{{ route('dashboard') }}" class="sb-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="sb-icon">🏠</span> Beranda
            </a>
            <a href="{{ route('certifications.my') }}" class="sb-link {{ request()->routeIs('certifications.my') ? 'active' : '' }}">
                <span class="sb-icon">🎓</span> Sertifikasi Saya
            </a>
            <a href="{{ route('calendar.my') }}" class="sb-link {{ request()->routeIs('calendar.my') ? 'active' : '' }}">
                <span class="sb-icon">📅</span> Kalender Saya
            </a>
            <a href="{{ route('training.my') }}" class="sb-link {{ request()->routeIs('training.my') ? 'active' : '' }}">
                <span class="sb-icon">📚</span> Riwayat Diklat
            </a>
        @endif

        <a href="{{ route('profile.index') }}" class="sb-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <span class="sb-icon">⚙</span> Profil & Sandi
        </a>
    </nav>

    {{-- ===== LOGOUT — Paling simpel, pasti tampil ===== --}}
    <div class="sb-footer">
        <div class="sb-user">
            <div class="sb-avatar">{{ substr(auth()->user()->name, 0, 2) }}</div>
            <div style="overflow:hidden;flex:1;min-width:0;">
                <div class="sb-uname">{{ auth()->user()->name }}</div>
                <div class="sb-urole">{{ auth()->user()->role === 'hrd_admin' ? 'HRD Admin' : 'Karyawan' }}</div>
            </div>
        </div>

        {{-- LOGOUT BUTTON - uses GET /do-logout to avoid POST issues --}}
        <a href="{{ route('logout.get') }}"
           onclick="return confirm('Yakin ingin keluar?')"
           class="sb-logout-btn"
           style="display:flex;text-decoration:none;">
            ⏻ &nbsp;Keluar dari Sistem
        </a>
    </div>
</aside>

{{-- ===== MAIN CONTENT ===== --}}
<div class="main">
    <header class="topbar">
        <div style="display:flex;align-items:center;gap:12px;">
            <button class="mobile-btn" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
            <div>
                <div class="topbar-title">@yield('page-title','Dashboard')</div>
                <div class="topbar-crumb">@yield('breadcrumb','RS Hermina Ciputat')</div>
            </div>
        </div>
        <div class="topbar-date" id="tgl"></div>
    </header>

    @if(session('success'))
        <div style="padding:14px 24px 0;">
            <div class="alert-flash success">✓ {{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div style="padding:14px 24px 0;">
            <div class="alert-flash error">⚠ {{ session('error') }}</div>
        </div>
    @endif

    <main class="page-body">
        @yield('content')
    </main>
</div>

<script>
// Date
(function(){
    var el=document.getElementById('tgl');
    if(el) el.textContent=new Date().toLocaleDateString('id-ID',{weekday:'long',year:'numeric',month:'long',day:'numeric'});
})();

// Auto-dismiss flash
setTimeout(function(){
    document.querySelectorAll('.alert-flash').forEach(function(el){
        el.style.transition='opacity 0.4s';
        el.style.opacity='0';
        setTimeout(function(){el.remove();},400);
    });
},4000);

var csrfToken = document.querySelector('meta[name="csrf-token"]') ?
    document.querySelector('meta[name="csrf-token"]').content : '';

function openModal(id){document.getElementById(id).classList.add('active');}
function closeModal(id){document.getElementById(id).classList.remove('active');}
</script>

@stack('scripts')
</body>
</html>
