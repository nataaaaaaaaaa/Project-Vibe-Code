@extends('layouts.app')

@section('judul-bar', 'Beranda')

@section('isi')
    <div>
        <p class="lead">Selamat datang,</p>
        <h2 style="font-size:1.4rem">{{ $nama }}</h2>
    </div>

    <div class="kartu" aria-label="Kartu peserta contoh">
        <div class="baris">
            <small>Kartu Peserta JKN-KIS (contoh)</small>
            <span class="status">Aktif</span>
        </div>
        <p class="nomor">0000 0000 0000</p>
        <small>{{ $nama }}</small>
    </div>

    <div class="menu">
        <a class="tile utama" href="{{ route('antrean.form') }}">
            <span class="ico" aria-hidden="true">🗓️</span>
            <strong>Antrean Online</strong>
            <small>Daftar antrean faskes</small>
        </a>
        <a class="tile utama" href="{{ route('kartu', ['baru' => 1]) }}">
            <span class="ico" aria-hidden="true">🪪</span>
            <strong>Kartu Digital</strong>
            <small>Tampilkan kartu peserta</small>
        </a>
        <div class="tile mati" aria-disabled="true">
            <span class="ico" aria-hidden="true">📍</span>
            <strong>Cari Faskes</strong>
            <small>Belum tersedia di prototipe</small>
        </div>
        <div class="tile mati" aria-disabled="true">
            <span class="ico" aria-hidden="true">🧾</span>
            <strong>Info Iuran</strong>
            <small>Belum tersedia di prototipe</small>
        </div>
    </div>

    <div class="card soft">
        <p class="label">Mulai dari sini</p>
        <p class="lead" style="color:var(--ink)">Pilih menu yang ingin Anda gunakan, misalnya Antrean Online atau Kartu Digital.</p>
    </div>
@endsection