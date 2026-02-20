{{-- Menggunakan layout utama dashboard agar seragam --}}
@extends('layouts.dashboard')

@section('title', 'Penandatangan | KONAN BPS')

@section('content')

<style>
    /* Styling khusus untuk header tabel agar warnanya oranye/coklat seperti di gambar referensi */
    .table-header-bps {
        background-color: #b35900; /* Warna coklat/oranye tua */
        color: white;
        text-align: center;
        font-weight: bold;
    }

    /* Styling untuk merapikan tabel */
    .table td {
        vertical-align: middle;
        text-align: center;
    }

    /* Styling untuk ikon aksi */
    .action-icon {
        margin: 0 5px;
        font-size: 1.1rem;
        cursor: pointer;
        text-decoration: none;
    }
    .icon-add { color: #0d6efd; } /* Biru */
    .icon-edit { color: #0d6efd; } /* Biru */
    .icon-delete { color: #dc3545; } /* Merah */
    .icon-link { color: #0d6efd; } /* Biru */
</style>

<div class="container-fluid px-4">
    <h1 class="mt-4">PENANDATANGAN</h1>
    
    {{-- Card container putih --}}
    <div class="card mb-4 mt-4 shadow-sm border-0" style="border-radius: 15px;">
        <div class="card-body p-4">
            
            {{-- Tabel Data --}}
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                    <thead class="table-header-bps">
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Nama</th>
                            <th width="25%">NIP</th>
                            <th width="25%">Jabatan</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penandatangan as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item['nama'] }}</td>
                            <td>{{ $item['nip'] }}</td>
                            <td>{{ $item['jabatan'] }}</td>
                            <td>
                                {{-- Tombol Aksi (Add, Edit, Delete, Link) --}}
                                {{-- Ganti class "fas fa-..." dengan ikon yang sesuai jika projectmu menggunakan library lain --}}
                                
                                {{-- Ikon Tambah (Plus Biru) --}}
                                <a href="#" class="action-icon icon-add" title="Tambah">
                                    <i class="fas fa-plus-circle"></i>
                                </a>
                                
                                {{-- Ikon Edit (Pensil Biru) --}}
                                <a href="#" class="action-icon icon-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                {{-- Ikon Hapus (Tempat Sampah Merah) --}}
                                <a href="#" class="action-icon icon-delete" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>

                                {{-- Ikon Link (Panah Keluar Biru) --}}
                                <a href="#" class="action-icon icon-link" title="Detail/Link">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center p-3">Belum ada data penandatangan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- Akhir Tabel Data --}}

            {{-- Garis pembatas di bawah seperti di gambar --}}
            <hr class="mt-5 mb-3" style="border-top: 2px solid #ccc;">

        </div>
    </div>
</div>

@endsection