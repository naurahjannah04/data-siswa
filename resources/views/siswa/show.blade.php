
@extends('layout')

@section('title', 'Detail Siswa')

@section('content')

<div class="card">

    <h2>🌷 Informasi Lengkap Siswa</h2>

    <div class="detail">

        <div class="detail-item">
            <small>Nomor Induk</small>
            <p>{{ $siswa->nomor_induk }}</p>
        </div>

        <div class="detail-item">
            <small>Nama Lengkap</small>
            <p>{{ $siswa->nama_lengkap }}</p>
        </div>

        <div class="detail-item">
            <small>Jenis Kelamin</small>
            <p>{{ $siswa->jenis_kelamin }}</p>
        </div>

        <div class="detail-item">
            <small>Tempat Lahir</small>
            <p>{{ $siswa->tempat_lahir }}</p>
        </div>

        <div class="detail-item">
            <small>Tanggal Lahir</small>
            <p>{{ $siswa->tanggal_lahir }}</p>
        </div>

        <div class="detail-item">
            <small>Nomor Telepon</small>
            <p>{{ $siswa->nomor_telepon }}</p>
        </div>

        <div class="detail-item">
            <small>Email</small>
            <p>{{ $siswa->email }}</p>
        </div>

        <div class="detail-item">
            <small>Alamat</small>
            <p>{{ $siswa->alamat }}</p>
        </div>

    </div>

    <br>

    <a href="/siswa" class="btn btn-purple">Kembali</a>

    <a href="/siswa/{{ $siswa->id }}/edit" class="btn">
        Edit Data
    </a>

</div>

@endsection
