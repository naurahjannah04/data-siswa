
@extends('layout')

@section('title', 'Daftar Siswa - Floral Student')

@section('content')

<div class="stats">
    <div class="stat-card">
        <p>🌸 Total Siswa</p>
        <h2>{{ $siswas->count() }}</h2>
    </div>

    <div class="stat-card">
        <p>🌷 Sistem</p>
        <h2>Aktif</h2>
    </div>

    <div class="stat-card">
        <p>💗 Tahun Akademik</p>
        <h2>2026</h2>
    </div>
</div>

<div class="card">

    <h2>🌺 Daftar Data Siswa</h2>

    @if(session('pesan'))
        <div class="alert">
            {{ session('pesan') }}
        </div>
    @endif

    <a href="/siswa/create" class="btn">
        + Tambah Siswa
    </a>

    <form action="/siswa" method="GET" class="search">
        <input type="text"
               name="cari"
               value="{{ request('cari') }}"
               placeholder="Cari nama atau nomor induk siswa...">

        <button class="btn">Cari 🔍</button>
    </form>

    <div class="table-wrap">
        <table>
            <tr>
                <th>No</th>
                <th>Nomor Induk</th>
                <th>Nama Lengkap</th>
                <th>Jenis Kelamin</th>
                <th>Aksi</th>
            </tr>

            @forelse($siswas as $siswa)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $siswa->nomor_induk }}</td>
                <td>🌸 {{ $siswa->nama_lengkap }}</td>
                <td>{{ $siswa->jenis_kelamin }}</td>

                <td>
                    <a href="/siswa/{{ $siswa->id }}"
                       class="btn btn-purple">Detail</a>

                    <a href="/siswa/{{ $siswa->id }}/edit"
                       class="btn">Edit</a>

                    <form action="/siswa/{{ $siswa->id }}"
                          method="POST"
                          style="display:inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-red"
                                onclick="return confirm('Yakin ingin menghapus data?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center">
                    🌷 Belum ada data siswa.
                </td>
            </tr>
            @endforelse
        </table>
    </div>

</div>

@endsection
