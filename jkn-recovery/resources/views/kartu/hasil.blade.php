@extends('layouts.app')

@section('judul-bar', 'Kartu Digital')
@section('kembali', route('beranda'))

@section('isi')
@if ($status === 'sukses')
<div class="kartu" aria-label="Kartu peserta contoh">
    <div class="baris">
        <small>Kartu Peserta JKN-KIS (contoh)</small>
        <span class="status">Aktif</span>
    </div>
    <p class="nomor">{{ $data['Nomor kartu'] }}</p>
    <small>{{ $data['Nama'] }}</small>
</div>

<div class="card">
    <dl class="dl">
        @foreach ($data as $kunci => $nilai)
        <dt>{{ $kunci }}</dt>
        <dd>{{ $nilai }}</dd>
        @endforeach
    </dl>
</div>

<p class="note">Data pada layar ini adalah contoh.</p>
<a class="btn" href="{{ route('beranda') }}">Selesai</a>
@else
<div class="errhead">
    <div class="lencana" aria-hidden="true">!</div>
    <h3>Kartu digital belum bisa ditampilkan</h3>
</div>

<p style="margin:0;font-size:1.05rem">Data kartu belum berhasil dimuat. Penyebabnya bisa sinyal yang lemah atau layanan yang sedang sibuk. Kartu dan data kepesertaan Anda tidak hilang.</p>

<div class="chips2">
    <span class="pill warn">Coba lagi sebentar lagi</span>
    <span class="pill">Ada data cadangan untuk petugas</span>
</div>

<div class="aksi">
    <a class="btn" href="{{ route('kartu') }}">Coba Lagi</a>
    <a class="btn sec" href="{{ route('kartu.cadangan') }}">Tunjukkan data ke petugas</a>

    <details class="bantuan">
        <summary>Butuh bantuan?</summary>
        <ol>
            <li>Periksa sinyal internet Anda.</li>
            <li>Tunggu sebentar, lalu ketuk Coba Lagi.</li>
            <li>Jika Anda sedang di loket, ketuk Tunjukkan data ke petugas, atau tunjukkan kartu fisik dan kartu identitas.</li>
        </ol>
        <p class="note">Untuk bantuan resmi, hubungi layanan pelanggan BPJS Kesehatan lewat aplikasi resmi.</p>
    </details>
</div>
@endif
@endsection