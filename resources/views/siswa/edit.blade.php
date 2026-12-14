
@extends('layout')

@section('title', 'Edit Siswa')

@section('content')

<div class="card">

    <h2>🌺 Edit Data Siswa</h2>

    <form action="/siswa/{{ $siswa->id }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nomor Induk</label>
        <input type="text" name="nomor_induk"
               value="{{ old('nomor_induk', $siswa->nomor_induk) }}">

        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap"
               value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}">

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin">
            <option value="Laki-laki"
                {{ $siswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                Laki-laki
            </option>

            <option value="Perempuan"
                {{ $siswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                Perempuan
            </option>
        </select>

        <label>Tempat Lahir</label>
        <input type="text" name="tempat_lahir"
               value="{{ $siswa->tempat_lahir }}">

        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir"
               value="{{ $siswa->tanggal_lahir }}">

        <label>Alamat</label>
        <textarea name="alamat">{{ $siswa->alamat }}</textarea>

        <label>Nomor Telepon</label>
        <input type="text" name="nomor_telepon"
               value="{{ $siswa->nomor_telepon }}">

        <label>Email</label>
        <input type="email" name="email"
               value="{{ $siswa->email }}">

        <button class="btn">💗 Update Data</button>
        <a href="/siswa" class="btn btn-purple">Kembali</a>

    </form>

</div>

@endsection
