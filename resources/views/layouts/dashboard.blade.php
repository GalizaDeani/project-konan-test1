<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Konan BPS')</title> 
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        /* ... (CSS kamu tetap sama, tidak ada yang diubah) ... */
        :root {
            --primary: #ff8c00;
            --primary-light: #fff7ed;
            --text-dark: #1e293b;
            --text-gray: #64748b;
            --bg-body: #f8fafc;
            --sidebar-width: 260px;
            --transition: all 0.25s ease;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f8fafc, #eef2ff);
            color: var(--text-dark);
        }

        .wrapper { display: flex; min-height: 100vh; }

        /* ================= SIDEBAR ================= */
        .sidebar {
            width: var(--sidebar-width);
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            padding: 24px 16px;
            position: fixed;
            top: 0; bottom: 0; left: 0;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        }

        /* BRAND */
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 1.25rem;
            margin-bottom: 32px;
            transition: var(--transition);
        }

        .brand:hover { transform: translateX(4px); }

        .brand-logo {
            width: 36px;
            height: 36px;
        }

        /* NAVIGATION */
        .nav-link {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px;
            border-radius: 10px;
            text-decoration: none;
            color: var(--text-gray);
            font-size: 0.95rem;
            margin-bottom: 6px;
            transition: var(--transition);
            cursor: pointer;
        }

        .nav-link i.icon-main { margin-right: 12px; }

        .nav-link:hover {
            background: #ffffff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            transform: translateX(6px);
            color: var(--primary);
        }

        .nav-link.active {
            background: var(--primary-light);
            box-shadow: inset 3px 0 0 var(--primary);
            color: var(--primary);
            font-weight: 600;
        }

        /* Hilangkan border & outline button nav-link */
        button.nav-link {
            border: none;
            background: none;
            width: 100%;
            text-align: left;
        }

        button.nav-link:focus {
            outline: none;
            box-shadow: none;
        }

        /* SUBMENU */
        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: 0.3s ease;
        }

        .submenu.open { max-height: 300px; }

        .submenu-link {
            display: flex;
            align-items: center;
            padding: 10px 16px 10px 48px;
            text-decoration: none;
            color: var(--text-gray);
            font-size: 0.9rem;
            border-radius: 8px;
            transition: var(--transition);
            position: relative; /* <-- Perbaikan: dipindah ke sini agar rapi */
        }

        .submenu-link:hover {
            background: #f8fafc;
            color: var(--primary);
            padding-left: 54px;
        }

        .chevron-icon { transition: transform 0.3s ease; }
        .rotate-down { transform: rotate(90deg); }

        /* Tambah titik di submenu */
        .submenu-link::before {
            content: "•";
            position: absolute;
            left: 28px;
            font-size: 18px;
            color: var(--primary);
        }

        /* PROFILE SECTION */
        .user-profile {
            margin-top: auto;
            position: relative;
        }

        .user-toggle {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px;
            border-radius: 14px;
            background: #f8fafc;
            cursor: pointer;
            transition: var(--transition);
        }

        .user-toggle:hover {
            background: #ffffff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            transition: var(--transition);
        }

        .avatar:hover {
            transform: scale(1.05);
            box-shadow: 0 0 0 4px rgba(255,140,0,0.15);
        }

        /* DROPDOWN */
        .user-dropdown {
            position: absolute;
            bottom: 75px;
            left: 0;
            width: 100%;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            transform: translateY(10px);
            opacity: 0;
            pointer-events: none;
            transition: var(--transition);
            overflow: hidden;
        }

        .user-dropdown.show {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }

        .dropdown-header {
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .dropdown-email {
            font-size: 0.75rem;
            color: #6b7280;
        }

        .dropdown-divider {
            height: 1px;
            background: #f1f5f9;
        }

        .dropdown-item {
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-dark);
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .dropdown-item:hover {
            background: #f8fafc;
            padding-left: 22px;
        }

        #chevronIcon { transition: transform 0.25s ease; }
        .rotate-up { transform: rotate(180deg); }

        /* MAIN */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 40px;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="wrapper">

    <aside class="sidebar">

        <div class="brand">
            <img src="{{ asset('images/logo-bps.png') }}" class="brand-logo" alt="Logo">
            <span>Konan BPS</span>
        </div>

        <nav>

            <a href="{{ route('dashboard') }}" 
               class="nav-link {{ Request::routeIs('dashboard') ? 'active' : '' }}">
                <div><i class="bi bi-grid icon-main"></i> Dashboard</div>
            </a>

            @auth
            @if(Auth::user()->role == 'admin')
            <a href="{{ route('kelola-pengguna') }}" 
               class="nav-link {{ Request::routeIs('kelola-pengguna*') ? 'active' : '' }}">
                <div><i class="bi bi-people icon-main"></i> Kelola Pengguna</div>
            </a>
            @endif
            @endauth

            <a href="{{ route('penandatangan.index') }}" class="nav-link {{ Request::routeIs('penandatangan.*') ? 'active' : '' }}">
                <div><i class="bi bi-pen icon-main"></i> Penandatanganan</div>
            </a>

            <a href="#" class="nav-link">
                <div><i class="bi bi-envelope icon-main"></i> DIPA</div>
            </a>

            @auth
            @if(Auth::user()->role == 'admin')
            <a href="#" class="nav-link">
                <div><i class="bi bi-folder icon-main"></i> Kelola Template</div>
            </a>
            @endif
            @endauth

            <button class="nav-link" onclick="toggleSubmenu('submenu-dokumen', this)">
                <div><i class="bi bi-file-earmark-plus icon-main"></i> Buat Dokumen</div>
                <i class="bi bi-chevron-right chevron-icon"></i>
            </button>

            <div id="submenu-dokumen" class="submenu">
                <a href="#" class="submenu-link">Surat Pesanan</a>
                <a href="#" class="submenu-link">Surat Kontrak</a>
            </div>
            <a href="#" class="nav-link">
                <div><i class="bi bi-collection icon-main"></i> Daftar Surat Pesanan</div>
            </a>

        </nav>

        <div class="user-profile">

            <div class="user-toggle" onclick="toggleUserDropdown()">
                <div class="user-info">
                    <div class="avatar">
                        {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                    </div>
                    <div>
                        <div style="font-weight:600;">
                            {{ Auth::user()->name ?? 'User' }}
                        </div>
                    </div>
                </div>
                <i id="chevronIcon" class="bi bi-chevron-down"></i>
            </div>

            <div id="userDropdown" class="user-dropdown">

                <div class="dropdown-header">
                    <div class="avatar">
                        {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                    </div>
                    <div>
                        <div style="font-weight:600;">
                            {{ Auth::user()->name ?? 'User' }}
                        </div>
                        <div class="dropdown-email">
                            {{ Auth::user()->email ?? 'user@example.com' }}
                        </div>
                    </div>
                </div>

                <div class="dropdown-divider"></div>

                <a href="#" class="dropdown-item">
                    <i class="bi bi-gear"></i> Settings
                </a>

                <a href="#" class="dropdown-item"
                   onclick="event.preventDefault(); confirmLogout()">
                    <i class="bi bi-box-arrow-right"></i> Log Out
                </a>

            </div>
        </div>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>

    </aside>

    <main class="main-content">
        @yield('content')
    </main>

</div>

<script>
function toggleSubmenu(id, btn) {
    const submenu = document.getElementById(id);
    const icon = btn.querySelector('.chevron-icon');
    
    // Toggle class open
    submenu.classList.toggle('open');
    icon.classList.toggle('rotate-down');
}

function toggleUserDropdown() {
    const dropdown = document.getElementById('userDropdown');
    const icon = document.getElementById('chevronIcon');
    dropdown.classList.toggle('show');
    icon.classList.toggle('rotate-up');
}

function confirmLogout() {
    if(confirm('Yakin ingin keluar aplikasi?')) {
        document.getElementById('logout-form').submit();
    }
}
</script>

</body>
</html>