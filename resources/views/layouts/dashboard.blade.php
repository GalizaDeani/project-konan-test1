<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Konan BPS')</title> 
    
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        /* --- 1. GLOBAL VARIABLES & RESET --- */
        :root {
            --primary: #ff8c00;      /* Warna Utama (Oranye BPS) */
            --primary-light: #fff7ed; /* Warna Background Aktif */
            --text-dark: #1e293b;
            --text-gray: #64748b;
            --bg-body: #f1f5f9;
            --sidebar-width: 260px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { box-sizing: border-box; }
        
        body {
            background-color: var(--bg-body);
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
        }

        /* --- 2. LAYOUT STRUCTURE --- */
        .wrapper { display: flex; min-height: 100vh; width: 100%; }

        /* --- 3. SIDEBAR --- */
        .sidebar {
            width: var(--sidebar-width);
            min-width: var(--sidebar-width);
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            padding: 24px 16px;
            position: fixed;
            top: 0; bottom: 0; left: 0;
            z-index: 1000;
            transition: var(--transition);
        }

        /* Logo Brand */
        .brand {
            display: flex; align-items: center; gap: 12px;
            font-weight: 700; font-size: 1.25rem; color: var(--text-dark);
            margin-bottom: 32px; padding-left: 8px;
        }

        /* Navigation Links */
        .nav-link {
            display: flex; align-items: center; justify-content: space-between;
            padding: 12px 16px;
            color: var(--text-gray);
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 4px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: 0.2s;
            cursor: pointer;
            border: none;
            background: transparent;
            width: 100%;
        }

        .nav-link i.icon-main { margin-right: 12px; font-size: 1.1rem; }
        
        /* Hover & Active States */
        .nav-link:hover { background-color: #f8fafc; color: var(--primary); }
        .nav-link.active { background-color: var(--primary-light); color: var(--primary); font-weight: 600; }

        /* --- 4. SUBMENU (CLEAN BULLET STYLE) --- */
        .submenu {
            overflow: hidden;
            max-height: 0; /* Default tertutup */
            transition: max-height 0.3s ease-in-out;
            padding-left: 0; /* Reset padding default */
        }
        
        .submenu.open { max-height: 300px; /* Cukup tinggi untuk konten */ }

        .submenu-link {
            display: flex; align-items: center;
            padding: 10px 16px 10px 48px; /* Indentasi ke dalam */
            color: var(--text-gray);
            text-decoration: none;
            font-size: 0.9rem;
            transition: 0.2s;
            border-radius: 8px;
        }

        /* Titik Bullet */
        .submenu-bullet {
            width: 6px; height: 6px;
            background-color: #cbd5e1;
            border-radius: 50%;
            margin-right: 12px;
            transition: 0.2s;
        }

        .submenu-link:hover { background-color: #f8fafc; color: var(--primary); }
        .submenu-link:hover .submenu-bullet { background-color: var(--primary); transform: scale(1.2); }

        /* Rotasi Panah Chevron */
        .chevron-icon { transition: transform 0.3s; font-size: 0.8rem; }
        .rotate-down { transform: rotate(90deg); }


        /* --- 5. USER PROFILE (BOTTOM) --- */
        .user-profile {
            margin-top: auto;
            display: flex; align-items: center; gap: 12px;
            padding: 16px;
            border-top: 1px solid #f1f5f9;
            background: #f8fafc;
            border-radius: 12px;
        }
        .avatar {
            width: 36px; height: 36px;
            background: #e2e8f0;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 600; color: #64748b;
        }

        /* --- 6. MAIN CONTENT --- */
        .main-content {
            flex-grow: 1;
            padding: 30px;
            margin-left: var(--sidebar-width); /* Geser konten ke kanan */
            transition: margin-left 0.3s ease;
            width: 100%;
        }

        /* --- 7. MOBILE RESPONSIVE --- */
        .mobile-toggle-btn { display: none; font-size: 1.5rem; cursor: pointer; border: none; background: none; color: var(--text-dark); margin-bottom: 20px; }
        .close-sidebar-btn { display: none; cursor: pointer; color: var(--text-gray); font-size: 1.2rem;}
        .sidebar-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 999; opacity: 0; transition: opacity 0.3s; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); box-shadow: none; }
            .sidebar.show { transform: translateX(0); box-shadow: 4px 0 20px rgba(0,0,0,0.1); }
            
            .main-content { margin-left: 0; padding: 20px; }
            
            .mobile-toggle-btn { display: block; }
            .close-sidebar-btn { display: block; }
            
            .sidebar-overlay { display: block; visibility: hidden; }
            .sidebar-overlay.show { visibility: visible; opacity: 1; }
        }
    </style>
</head>
<body>

{{-- Overlay Gelap untuk Mobile --}}
<div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

<div class="wrapper">
    
    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <img src="{{ asset('img/logo-bps.png') }}" alt="Logo" width="32" onerror="this.style.display='none'">
            <span>Konan BPS</span>
            {{-- Tombol Close di Mobile --}}
            <div style="margin-left: auto;">
                <i class="bi bi-x-lg close-sidebar-btn" onclick="toggleSidebar()"></i>
            </div>
        </div>

        <nav>
            {{-- 1. Dashboard --}}
            <a href="{{ route('dashboard') }}" class="nav-link {{ Request::routeIs('dashboard') ? 'active' : '' }}">
                <div style="display:flex; align-items:center;">
                    <i class="bi bi-grid icon-main"></i> Dashboard
                </div>
            </a>
            
            {{-- 2. Kelola Pengguna (ADMIN ONLY) --}}
            @auth
                @if(Auth::user()->role == 'admin')
                    <a href="{{ route('kelola-pengguna') }}" class="nav-link {{ Request::routeIs('kelola-pengguna*') ? 'active' : '' }}">
                        <div style="display:flex; align-items:center;">
                            <i class="bi bi-people icon-main"></i> Kelola Pengguna
                        </div>
                    </a>
                @endif
            @endauth

            {{-- 3. Penandatanganan --}}
            <a href="#" class="nav-link">
                <div style="display:flex; align-items:center;">
                    <i class="bi bi-pen icon-main"></i> Penandatanganan
                </div>
            </a>

            {{-- 4. DIPA --}}
            <a href="#" class="nav-link">
                <div style="display:flex; align-items:center;">
                    <i class="bi bi-envelope icon-main"></i> DIPA
                </div>
            </a>

            {{-- 5. Kelola Template (ADMIN ONLY - DISINI PERUBAHANNYA) --}}
            @auth
                @if(Auth::user()->role == 'admin')
                    <a href="#" class="nav-link">
                        <div style="display:flex; align-items:center;">
                            <i class="bi bi-folder icon-main"></i> Kelola Template
                        </div>
                    </a>
                @endif
            @endauth

            {{-- 6. Menu Dropdown: Buat Dokumen --}}
            <div>
                <button class="nav-link" onclick="toggleSubmenu('submenu-dokumen', this)">
                    <div style="display: flex; align-items: center;">
                        <i class="bi bi-file-earmark-plus icon-main"></i> Buat Dokumen
                    </div>
                    <i class="bi bi-chevron-right chevron-icon"></i>
                </button>
                
                {{-- Area Submenu Bullet Style --}}
                <div id="submenu-dokumen" class="submenu">
                    <a href="#" class="submenu-link">
                        <span class="submenu-bullet"></span> Surat Pesanan
                    </a>
                    <a href="#" class="submenu-link">
                        <span class="submenu-bullet"></span> Surat Kontrak
                    </a>
                </div>
            </div>

            {{-- 7. Daftar Pesanan --}}
            <a href="#" class="nav-link">
                <div style="display:flex; align-items:center;">
                    <i class="bi bi-collection icon-main"></i> Daftar Surat Pesanan
                </div>
            </a>
        </nav>

        {{-- Profil User di Bawah --}}
        <div class="user-profile">
            <div class="avatar">
                {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
            </div>
            <div style="flex-grow: 1; overflow: hidden;">
                <div style="font-weight: 600; font-size: 0.9rem; white-space: nowrap; text-overflow: ellipsis; overflow: hidden; color: #334155;">
                    {{ Auth::user()->name ?? 'Guest' }}
                </div>
                <a href="#" onclick="event.preventDefault(); confirmLogout()" style="font-size: 0.8rem; color: var(--primary); text-decoration: none; font-weight: 500;">
                    Log out
                </a>
            </div>
        </div>
        
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </aside>

    {{-- KONTEN UTAMA --}}
    <main class="main-content">
        <button class="mobile-toggle-btn" onclick="toggleSidebar()">
            <i class="bi bi-list"></i> Menu
        </button>

        {{-- Tempat Konten Halaman --}}
        @yield('content')
    </main>

</div>

{{-- JAVASCRIPT --}}
<script>
    // 1. Fungsi Buka/Tutup Sidebar (Mobile)
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    }

    // 2. Fungsi Dropdown Submenu
    function toggleSubmenu(id, btn) {
        const submenu = document.getElementById(id);
        const icon = btn.querySelector('.chevron-icon');
        
        // Toggle tinggi menu
        submenu.classList.toggle('open');
        
        // Putar panah
        if (submenu.classList.contains('open')) {
            icon.classList.add('rotate-down');
        } else {
            icon.classList.remove('rotate-down');
        }
    }

    // 3. Fungsi Logout
    function confirmLogout() {
        if(confirm('Yakin ingin keluar aplikasi?')) {
            document.getElementById('logout-form').submit();
        }
    }
</script>

</body>
</html>