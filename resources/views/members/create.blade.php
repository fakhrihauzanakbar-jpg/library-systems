@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Anggota</h2>

    @if ($errors->any())
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('members.store') }}" method="POST">
        @csrf

        <p>Nama:</p>
        <input type="text" name="nama" value="{{ old('nama') }}" required>

        <p>Alamat:</p>
        <textarea name="alamat">{{ old('alamat') }}</textarea>

        <p>No. Telepon:</p>
        <input type="text" name="no_telepon" value="{{ old('no_telepon') }}">

        <p>Email:</p>
        <input type="email" name="email" value="{{ old('email') }}">

        <br><br>
        <button type="submit">Simpan Anggota</button>
        <a href="{{ route('members.index') }}">Kembali</a>
    </form>
</div>
@endsection
