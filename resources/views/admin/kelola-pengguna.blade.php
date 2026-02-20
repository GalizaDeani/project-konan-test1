@extends('layouts.dashboard')

@section('content')

{{-- 1. CSS DIPISAH AGAR RAPI --}}
<style>
    .page-container { padding: 24px; max-width: 100%; }
    .page-title { font-size: 28px; font-weight: 700; color: #111827; margin-bottom: 6px; }
    .page-subtitle { color: #6b7280; margin-bottom: 24px; }

    .alert { padding: 12px 16px; border-radius: 8px; font-size: 14px; margin-bottom: 20px; border: 1px solid transparent; }
    .alert-success { background: #dcfce7; color: #166534; border-color: #bbf7d0; }
    .alert-danger { background: #fee2e2; color: #991b1b; border-color: #fecaca; }

    .form-card { background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; margin-bottom: 30px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end; }
    .form-group label { display: block; font-size: 13px; font-weight: 600; color: #4b5563; margin-bottom: 5px; }
    .form-control { width: 100%; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 6px; outline: none; transition: 0.2s; }
    .form-control:focus { border-color: #2563eb; }

    .btn { padding: 9px 15px; border-radius: 6px; font-weight: 600; cursor: pointer; border: none; font-size: 13px; transition: 0.2s; }
    .btn-primary { background-color: #2563eb; color: white; width: 100%; }
    .btn-primary:hover { background-color: #1d4ed8; }
    .btn-secondary { background: #f3f4f6; color: #374151; border: 1px solid #d1d5db; }
    .btn-danger { background: #ef4444; color: white; }

    .search-wrapper { margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
    .search-box { position: relative; width: 100%; max-width: 400px; }
    .search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); }
    .search-input { padding-left: 40px; }

    .icon-img {
        width: 16px;
        height: 16px;
    }

    .table-container { background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden; }
    .custom-table { width: 100%; border-collapse: collapse; min-width: 600px; }
    .custom-table th { background: #f9fafb; padding: 14px 16px; text-align: left; font-weight: 600; color: #374151; }
    .custom-table td { padding: 14px 16px; border-top: 1px solid #e5e7eb; color: #111827; }

    .badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .badge-admin { background: #dbeafe; color: #1e40af; }
    .badge-user { background: #f3f4f6; color: #374151; }
    .badge-you { font-size: 10px; background: #e0f2fe; color: #0369a1; padding: 2px 6px; border-radius: 4px; margin-left: 5px; }

    .modal-overlay { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); align-items: center; justify-content: center; }
    .modal-box { background: white; padding: 24px; border-radius: 12px; width: 90%; max-width: 500px; animation: fadeIn 0.3s; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
</style>

<div class="page-container">

    <h1 class="page-title">Kelola Pengguna</h1>
    <p class="page-subtitle">Tambah, pantau, dan kelola akses pengguna aplikasi.</p>

    {{-- Alert Messages --}}
    @if (session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- SEARCH --}}
    <div class="search-wrapper">
        <div class="search-box">
            <span class="search-icon">
                <img src="{{ asset('images/search.png') }}" alt="Search" class="icon-img">
            </span>
            <input type="text" id="searchInput" class="form-control search-input" onkeyup="searchTable()" placeholder="Cari nama atau email...">
        </div>
        <span id="searchCount" style="font-size: 13px; color: #6b7280; font-weight: 500;"></span>
    </div>

    {{-- FORM CREATE --}}
    <div class="form-card">
        <h3 style="margin:0 0 15px 0; border-bottom: 1px solid #f3f4f6; padding-bottom: 10px; color: #374151;">
            <img src="{{ asset('images/plus.png') }}" alt="Plus" class="icon-img" style="vertical-align:middle; margin-right:6px;">
            Tambah Pengguna Baru
        </h3>
        <form action="{{ route('kelola-pengguna.store') }}" method="POST" class="form-grid">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" required placeholder="Contoh: Budi Santoso">
            </div>
            <div class="form-group">
                <label>Alamat Email</label>
                <input type="email" name="email" class="form-control" required placeholder="User@gmail.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Min. 8 karakter">
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control">
                    <option value="user">User Biasa</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </div>
        </form>
    </div>

    {{-- SISANYA (TABLE, MODAL, SCRIPT) TIDAK DIUBAH SAMA SEKALI --}}


    {{-- TABLE DATA --}}
    <div class="table-container">
        <div style="overflow-x: auto;"> 
            <table class="custom-table" id="userTable">
                <thead>
                    <tr>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                    <tr>
                        <td>
                            <strong>{{ $user->name }}</strong>
                            @if(Auth::id() == $user->id) 
                                <span class="badge-you">YOU</span>
                            @endif
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge {{ $user->role == 'admin' ? 'badge-admin' : 'badge-user' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td style="display: flex; justify-content: center; gap: 8px;">
                            @if(Auth::id() != $user->id)
                                {{-- Tombol Edit dengan Data Attributes (Lebih Aman & Bersih) --}}
                                <button type="button" 
                                        class="btn btn-secondary btn-edit"
                                        data-id="{{ $user->id }}"
                                        data-name="{{ $user->name }}"
                                        data-email="{{ $user->email }}"
                                        data-role="{{ $user->role }}">
                                    Edit
                                </button>

                                <form action="{{ route('kelola-pengguna.destroy', $user->id) }}" 
      method="POST" 
      class="delete-form">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger">Hapus</button>
</form>

                            @else
                                <span style="color: #9ca3af; font-size: 12px;">(Sedang Login)</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="padding:30px; text-align:center; color:#9ca3af;">Belum ada data pengguna.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div> 
    </div>
</div>

{{-- MODAL EDIT --}}
<div id="editModal" class="modal-overlay">
    <div class="modal-box">
        <h3 style="margin-top:0; border-bottom:1px solid #eee; padding-bottom:10px;">✏️ Edit Data Pengguna</h3>
        
        {{-- Kita gunakan route placeholder yang nanti diganti via JS --}}
        <form id="editForm" action="#" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group" style="margin-bottom:15px;">
                <label>Nama Lengkap</label>
                <input type="text" name="name" id="edit_name" class="form-control" required>
            </div>

            <div class="form-group" style="margin-bottom:15px;">
                <label>Email</label>
                <input type="email" name="email" id="edit_email" class="form-control" required>
            </div>

            <div class="form-group" style="margin-bottom:15px;">
                <label>Role</label>
                <select name="role" id="edit_role" class="form-control">
                    <option value="user">User Biasa</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom:20px;">
                <label>Password Baru <small style="color:#9ca3af; font-weight:normal">(Opsional)</small></label>
                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti">
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <button type="button" onclick="closeEditModal()" class="btn btn-secondary" style="width: auto; flex:1;">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL DELETE --}}
<div id="deleteModal" class="modal-overlay">
    <div class="modal-box" style="text-align:center; max-width:420px;">
        
        <div style="font-size:60px; margin-bottom:10px;">🗑️</div>

        <h3 style="margin-bottom:10px; font-size:20px;">
            Yakin ingin menghapus user ini?
        </h3>

        <p id="deleteUserName" style="color:#6b7280; margin-bottom:25px;"></p>

        <div style="display:flex; gap:15px; justify-content:center;">
            <button type="button" onclick="closeDeleteModal()" 
                    class="btn btn-secondary" 
                    style="width:120px;">
                Cancel
            </button>

            <button type="button" id="confirmDeleteBtn" 
                    class="btn btn-danger" 
                    style="width:120px;">
                Delete
            </button>
        </div>
    </div>
</div>

{{-- SCRIPT --}}
<script>
    // --- 1. SETUP ROUTE EDIT ---
    // Simpan base URL untuk update di variabel JS agar dinamis
    // Asumsi route name: kelola-pengguna.update
    const updateRouteBase = "{{ route('kelola-pengguna.update', ':id') }}";

    // --- 2. MODAL LOGIC (Event Listener) ---
    // Kita pakai Event Listener ke class .btn-edit, lebih rapi daripada onclick HTML
    document.querySelectorAll('.btn-edit').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const email = this.getAttribute('data-email');
            const role = this.getAttribute('data-role');

            // 1. Ganti Action Form
            // Replace string ':id' dengan ID user yang asli
            let actionUrl = updateRouteBase.replace(':id', id);
            document.getElementById('editForm').action = actionUrl;

            // 2. Isi Input
            document.getElementById('edit_name').value = name;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_role').value = role;

            // 3. Buka Modal
            document.getElementById('editModal').style.display = 'flex';
        });
    });

    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }

    // Klik luar modal untuk tutup
    window.onclick = function(event) {
        const modal = document.getElementById('editModal');
        if (event.target == modal) {
            closeEditModal();
        }
    }

    // --- 3. SEARCH LOGIC ---
    function searchTable() {
        let input = document.getElementById("searchInput");
        let filter = input.value.toLowerCase();
        let table = document.getElementById("userTable");
        let tr = table.getElementsByTagName("tr");
        let visibleCount = 0;
        let totalCount = 0;

        for (let i = 1; i < tr.length; i++) { // Skip header (i=0)
            let tdName = tr[i].getElementsByTagName("td")[0];
            let tdEmail = tr[i].getElementsByTagName("td")[1];
            
            if (tdName && tdEmail) {
                totalCount++;
                let txtValueName = tdName.textContent || tdName.innerText;
                let txtValueEmail = tdEmail.textContent || tdEmail.innerText;
                
                if (txtValueName.toLowerCase().indexOf(filter) > -1 || txtValueEmail.toLowerCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                    visibleCount++;
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
        
        // Update Counter
        const counter = document.getElementById("searchCount");
        if(filter !== "") {
            counter.innerText = `Ditemukan ${visibleCount} dari ${totalCount} data`;
        } else {
            counter.innerText = "";
        }
    }
</script>
<script>
let formToSubmit = null;

// Tangkap semua form delete
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        formToSubmit = this;

        let row = this.closest('tr');
        let userName = row.querySelector('strong').innerText;

        document.getElementById('deleteUserName').innerText = `"${userName}"`;

        document.getElementById('deleteModal').style.display = 'flex';
    });
});

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (formToSubmit) {
        formToSubmit.submit();
    }
});
</script>

@endsection