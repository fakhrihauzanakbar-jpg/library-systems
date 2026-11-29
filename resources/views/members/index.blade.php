
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Anggota Perpustakaan</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <p>
        <a href="{{ route('members.create') }}">+ Tambah Anggota</a>
    </p>

    @if($members->count() > 0)
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>No. Telepon</th>
                    <th>Email</th>
                </tr>
            </thead>

            <tbody>
                @foreach($members as $member)
                    <tr>
                        <td>{{ $member->id }}</td>
                        <td>{{ $member->nama }}</td>
                        <td>{{ $member->alamat ?? '-' }}</td>
                        <td>{{ $member->no_telepon ?? '-' }}</td>
                        <td>{{ $member->email ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Belum ada anggota yang terdaftar.</p>
    @endif

    <br>
    <a href="{{ route('books.index') }}">Kembali ke Daftar Buku</a>
</div>
@endsection
