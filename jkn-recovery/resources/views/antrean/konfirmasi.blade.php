@extends('layouts.app')

@section('judul-bar', 'Konfirmasi')
@section('kembali', route('antrean.form'))

@section('isi')
    <p class="lead">Periksa data pendaftaran Anda. Pendaftaran belum dikirim sampai Anda menekan Setuju.</p>

    <div class="card">
        <p class="label">Data pendaftaran</p>
        <dl class="dl">
            @foreach ($ringkasan as $nama => $nilai)
                <dt>{{ $nama }}</dt>
                <dd>{{ $nilai }}</dd>
            @endforeach
        </dl>
    </div>

    <p class="note">Dengan menekan Setuju, Anda menyetujui pendaftaran antrean sebagai pasien di faskes yang dipilih.</p>

    <div class="aksi">
        <a class="btn" href="{{ route('antrean.proses') }}">Setuju dan daftar</a>
        <a class="btn sec" href="{{ route('antrean.form') }}">Ubah data</a>
    </div>
@endsection