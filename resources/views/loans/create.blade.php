@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Form Peminjaman Buku</h2>

    @if($errors->any())
        <div style="color: red;">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('loans.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 15px;">
            <label>Nama Anggota</label><br>
            <select name="member_id" required>
                <option value="">-- Pilih Anggota --</option>

                @foreach($members as $member)
                    <option value="{{ $member->id }}"
                        {{ old('member_id') == $member->id ? 'selected' : '' }}>
                        {{ $member->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Judul Buku</label><br>
            <select name="book_id" required>
                <option value="">-- Pilih Buku --</option>

                @foreach($books as $book)
                    <option value="{{ $book->id }}"
                        {{ old('book_id') == $book->id ? 'selected' : '' }}>
                        {{ $book->judul }} (Stok: {{ $book->stok }})
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Tanggal Pinjam</label><br>
            <input type="date"
                   name="tanggal_pinjam"
                   value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                   required>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Tanggal Jatuh Tempo</label><br>
            <input type="date"
                   name="tanggal_jatuh_tempo"
                   value="{{ old('tanggal_jatuh_tempo') }}"
                   required>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Jumlah Buku</label><br>
            <input type="number"
                   name="jumlah"
                   min="1"
                   value="{{ old('jumlah', 1) }}"
                   required>
        </div>

        <button type="submit">Simpan Peminjaman</button>
        <a href="{{ route('loans.index') }}">Kembali</a>
    </form>
</div>
@endsection
