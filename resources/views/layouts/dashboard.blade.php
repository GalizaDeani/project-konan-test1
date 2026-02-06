<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Konan BPS')</title> 
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        * { box-sizing: border-box; }
        body { background-color: #ffffff; margin: 0; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
        .d-flex-wrapper { display: flex; width: 100%; min-height: 100vh; }
        
        /* Sidebar Fixed */
        .sidebar { min-width: 250px; max-width: 250px; background-color: #ffffff; border-right: 1px solid #e5e7eb; display: flex; flex-direction: column; padding: 20px; position: fixed; height: 100vh; overflow-y: auto; }
        .sidebar-header { display: flex; align-items: center; gap: 10px; margin-bottom: 30px; font-weight: bold; font-size: 1.1rem; color: #333; }
        
        /* Menu */
        .menu-item { display: flex; align-items: center; padding: 10px 15px; color: #64748b; text-decoration: none; border-radius: 8px; margin-bottom: 5px; font-weight: 500; transition: all 0.2s; cursor: pointer; }
        .menu-item:hover { background-color: #f1f5f9; color: #333; }
        .menu-item.active { background-color: #f1f5f9; color: #333; font-weight: 600; }
        .menu-item i { margin-right: 12px; font-size: 1.1rem; }
        
        /* Submenu */
        .submenu { margin-left: 30px; font-size: 0.9rem; border-left: 2px solid #e2e8f0; padding-left: 10px; display: none; }
        .submenu a { display: block; padding: 5px 0; color: #64748b; text-decoration: none; }
        .submenu a:hover { color: #ff8c00; }
        
        /* User Profile */
        .user-profile { margin-top: auto; display: flex; align-items: center; gap: 10px; padding-top: 20px; border-top: 1px solid #e5e7eb; }
        .avatar { width: 35px; height: 35px; background-color: #e2e8f0; border-radius: 5px; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #64748b; }
        
        /* Main Content Wrapper */
        .main-content { flex-grow: 1; padding: 30px; margin-left: 250px; background-color: #ffffff; }
    </style>
</head>
<body>

<div class="d-flex-wrapper">
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('img/logo-bps.png') }}" alt="Logo" width="30" onerror="this.style.display='none'">
            <span>Konan BPS</span>
        </div>

        <nav class="nav flex-column">
            <a href="{{ route('dashboard') }}" class="menu-item {{ Request::is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i> Dashboard
            </a>
            
            <a href="/kelola-pengguna" class="menu-item"><i class="bi bi-people"></i> Kelola Pengguna</a>
            <a href="#" class="menu-item"><i class="bi bi-pen"></i> Penandatanganan</a>
            <a href="#" class="menu-item"><i class="bi bi-envelope"></i> DIPA</a>
            <a href="#" class="menu-item"><i class="bi bi-folder"></i> Kelola Template</a>

            <div class="menu-item" onclick="toggleMenu()" style="justify-content: space-between;">
                <div style="display: flex; align-items: center;">
                    <i class="bi bi-file-earmark-plus"></i> Buat Dokumen
                </div>
                <i id="arrow-icon" class="bi bi-chevron-right" style="font-size: 0.8rem;"></i>
            </div>
            <div id="submenu-dokumen" class="submenu mb-2">
                <a href="#">Surat Pesanan</a>
                <a href="#">Surat Kontrak</a>
            </div>

            <a href="#" class="menu-item"><i class="bi bi-files"></i> Daftar Surat Pesanan</a>
        </nav>

        <div class="user-profile">
            <div class="avatar">{{ substr(Auth::user()->name ?? 'U', 0, 1) }}</div>
            <div style="flex-grow: 1; overflow: hidden;">
                <div style="font-weight: bold; font-size: 0.9rem;">{{ Auth::user()->name ?? 'User' }}</div>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="font-size: 0.8rem; color: #ff8c00; text-decoration: none; cursor: pointer;">Log out</a>
            </div>
        </div>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
    </div>

    <div class="main-content">
        @yield('content')
    </div>
</div>

<script>
    function toggleMenu() {
        var submenu = document.getElementById("submenu-dokumen");
        var arrow = document.getElementById("arrow-icon");
        if (submenu.style.display === "block") {
            submenu.style.display = "none";
            arrow.classList.remove("bi-chevron-down");
            arrow.classList.add("bi-chevron-right");
        } else {
            submenu.style.display = "block";
            arrow.classList.remove("bi-chevron-right");
            arrow.classList.add("bi-chevron-down");
        }
    }
</script>

</body>
</html>