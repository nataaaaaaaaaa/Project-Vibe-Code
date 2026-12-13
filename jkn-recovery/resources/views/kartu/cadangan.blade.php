@extends('layouts.app')

@section('judul-bar', 'Data untuk petugas')
@section('kembali', route('kartu'))

@section('isi')
    <p class="lead">Tunjukkan layar ini ke petugas jika kartu digital belum bisa tampil, supaya data Anda bisa dicocokkan.</p>

    <div class="card">
        <p class="label">Data kepesertaan</p>
        <dl class="dl">
            @foreach ($data as $kunci => $nilai)
                <dt>{{ $kunci }}</dt><dd>{{ $nilai }}</dd>
            @endforeach
        </dl>
    </div>

    <p class="note">Bawa juga kartu identitas Anda. Data pada layar ini adalah contoh.</p>

    <div class="aksi">
        <a class="btn" href="{{ route('kartu') }}">Coba tampilkan kartu lagi</a>
        <a class="btn sec" href="{{ route('beranda') }}">Kembali ke beranda</a>
    </div>
@endsection