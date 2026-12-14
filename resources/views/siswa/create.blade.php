
@extends('layout')

@section('title', 'Tambah Siswa')

@section('content')

<div class="card">

    <h2>🌸 Tambah Siswa Baru</h2>

    <p style="margin-bottom:20px;color:#99788a">
        Silakan lengkapi informasi siswa di bawah ini.
    </p>

    <form action="/siswa" method="POST">
        @csrf

        <label>Nomor Induk</label>
        <input type="text" name="nomor_induk"
               value="{{ old('nomor_induk') }}"
               placeholder="Masukkan nomor induk">
        @error('nomor_induk') <p class="error">{{ $message }}</p> @enderror

        <label>Nama Lengkap</label>
        <input type="text" name="nama_lengkap"
               value="{{ old('nama_lengkap') }}"
               placeholder="Masukkan nama lengkap">
        @error('nama_lengkap') <p class="error">{{ $message }}</p> @enderror

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin">
            <option value="">Pilih jenis kelamin</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        <label>Tempat Lahir</label>
        <input type="text" name="tempat_lahir"
               placeholder="Masukkan tempat lahir">

        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir">

        <label>Alamat</label>
        <textarea name="alamat" rows="3"
                  placeholder="Masukkan alamat lengkap"></textarea>

        <label>Nomor Telepon</label>
        <input type="text" name="nomor_telepon"
               placeholder="Masukkan nomor telepon">

        <label>Email</label>
        <input type="email" name="email"
               placeholder="Masukkan alamat email">

        <button class="btn">🌷 Simpan Data</button>
        <a href="/siswa" class="btn btn-purple">Kembali</a>

    </form>

</div>

@endsection
