@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Transaksi Peminjaman Buku</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if($errors->any())
        <div style="color: red;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <p>
        <a href="{{ route('loans.create') }}">+ Tambah Peminjaman</a>
    </p>

    @if($loans->count() > 0)
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loans as $loan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $loan->member->nama }}</td>
                        <td>{{ $loan->book->judul }}</td>
                        <td>{{ $loan->jumlah }}</td>
                        <td>{{ $loan->tanggal_pinjam->format('d-m-Y') }}</td>
                        <td>{{ $loan->tanggal_jatuh_tempo->format('d-m-Y') }}</td>
                        <td>
                            {{ $loan->tanggal_kembali
                                ? $loan->tanggal_kembali->format('d-m-Y')
                                : '-' }}
                        </td>
                        <td>{{ ucfirst($loan->status) }}</td>
                        <td>
                            @if($loan->status === 'dipinjam')
                                <form action="{{ route('loans.return', $loan->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin mengembalikan buku ini?')">
                                    @csrf
                                    <button type="submit">
                                        Kembalikan
                                    </button>
                                </form>
                            @else
                                Selesai
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Belum ada transaksi peminjaman.</p>
    @endif
</div>
@endsection
