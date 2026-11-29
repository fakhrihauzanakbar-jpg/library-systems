@extends('layouts.app')

@section('content')

<div class="container">

    <h2>Dashboard Perpustakaan</h2>

    <p>Selamat datang di Library System.</p>

    <p>Aplikasi untuk mengelola data buku, kategori, anggota, dan transaksi perpustakaan.</p>

    <hr>

    <h3>Data Perpustakaan</h3>

    <div style="display: flex; flex-wrap: wrap; gap: 20px;">

        <div style="border: 1px solid #ccc; padding: 20px; min-width: 150px;">
            <h3>Jumlah Buku</h3>
            <h2>{{ $jumlahBuku }}</h2>
        </div>

        <div style="border: 1px solid #ccc; padding: 20px; min-width: 150px;">
            <h3>Jumlah Anggota</h3>
            <h2>{{ $jumlahMember }}</h2>
        </div>

        <div style="border: 1px solid #ccc; padding: 20px; min-width: 150px;">
            <h3>Jumlah Kategori</h3>
            <h2>{{ $jumlahKategori }}</h2>
        </div>

        <div style="border: 1px solid #ccc; padding: 20px; min-width: 150px;">
            <h3>Sedang Dipinjam</h3>
            <h2>{{ $jumlahPeminjaman }}</h2>
        </div>

        <div style="border: 1px solid #ccc; padding: 20px; min-width: 150px;">
            <h3>Sudah Dikembalikan</h3>
            <h2>{{ $jumlahPengembalian }}</h2>
        </div>

    </div>

    <hr>

    <h3>Menu Pengelolaan Perpustakaan</h3>

    <ul>
        <li><a href="{{ route('books.index') }}">Pengelolaan Buku</a></li>
        <li><a href="{{ route('categories.index') }}">Pengelolaan Kategori</a></li>
        <li><a href="{{ route('members.index') }}">Pengelolaan Anggota</a></li>
        <li><a href="{{ route('loans.index') }}">Transaksi Peminjaman dan Pengembalian</a></li>

        @can('manage-users')
            <li><a href="{{ route('users.index') }}">Pengelolaan Pengguna</a></li>
        @endcan
    </ul>

</div>

@endsection
