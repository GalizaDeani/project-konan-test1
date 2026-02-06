@extends('layouts.dashboard')

@section('content')
<div style="padding: 24px; max-width: 100%;">

    <h1 style="font-size: 28px; font-weight: 700; margin-bottom: 6px;">
        Kelola Pengguna
    </h1>
    <p style="color: #6b7280; margin-bottom: 24px;">
        Halaman untuk mengelola pengguna aplikasi.
    </p>

    @if (session('success'))
        <div style="
            background:#dcfce7;
            color:#166534;
            padding:12px 16px;
            border-radius:8px;
            margin-bottom:16px;
            font-size:14px;
        ">
            {{ session('success') }}
        </div>
    @endif

    <div style="
        background:#ffffff;
        border:1px solid #e5e7eb;
        border-radius:12px;
        overflow:hidden;
    ">
        <table style="width:100%; border-collapse:collapse;">
            <thead style="background:#f9fafb;">
                <tr>
                    <th style="padding:14px 16px; text-align:left; font-weight:600;">Username</th>
                    <th style="padding:14px 16px; text-align:left; font-weight:600;">Email</th>
                    <th style="padding:14px 16px; text-align:left; font-weight:600;">Password</th>
                    <th style="padding:14px 16px; text-align:center; font-weight:600;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $user)
                <tr style="border-top:1px solid #e5e7eb;">
                    <td style="padding:14px 16px;">{{ $user->name }}</td>
                    <td style="padding:14px 16px;">{{ $user->email }}</td>
                    <td style="padding:14px 16px;">********</td>
                    <td style="padding:14px 16px; text-align:center;">
                        <form action="/kelola-pengguna/{{ $user->id }}" method="POST"
                              onsubmit="return confirm('Yakin hapus user ini?')">
                            @csrf
                            @method('DELETE')
                            <button style="
                                background:#ef4444;
                                color:#ffffff;
                                border:none;
                                padding:6px 14px;
                                border-radius:8px;
                                font-size:14px;
                                font-weight:500;
                                cursor:pointer;
                            ">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="padding:20px; text-align:center; color:#9ca3af;">
                        Belum ada pengguna terdaftar
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
