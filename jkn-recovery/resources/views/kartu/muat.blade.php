@extends('layouts.app')

@section('judul-bar', 'Kartu Digital')
@section('kembali', route('beranda'))

@section('isi')
    <div class="center">
        <div class="spinner" aria-hidden="true"></div>
        <div class="status" id="status" role="status" aria-live="polite">Memuat kartu digital…</div>
        <p class="lead" id="keterangan">Mohon tunggu sebentar.</p>
    </div>

    <div>
        <div class="meter" aria-hidden="true"><b id="meter"></b></div>
        <p class="note" id="waktu">Menunggu 0 dari {{ $batas }} detik</p>
    </div>

    <a class="btn sec" href="{{ route('beranda') }}">Kembali ke beranda</a>

    <script>
        const batas = {{ $batas }};
        const hasilUrl = @json(url('/kartu/hasil'));
        let detik = 0, hasil = null, tunda = null;

        fetch(@json($muatUrl), {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json' },
        })
            .then(r => r.json())
            .then(d => { hasil = d.hasil; tunda = d.tunda; })
            .catch(() => { hasil = 'gagal'; tunda = 2; });

        const elStatus = document.getElementById('status');
        const elKet = document.getElementById('keterangan');
        const elWaktu = document.getElementById('waktu');
        const elMeter = document.getElementById('meter');

        const timer = setInterval(() => {
            detik++;

            // Pengaman: tidak ada jawaban sampai batas waktu, anggap gagal.
            if (tunda === null && detik >= batas) { hasil = 'gagal'; tunda = detik; }

            elWaktu.textContent = 'Menunggu ' + Math.min(detik, batas) + ' dari ' + batas + ' detik';
            elMeter.style.width = Math.min(100, detik / batas * 100) + '%';

            if (detik === 1) elStatus.textContent = 'Mengambil data kepesertaan…';
            if (detik >= 3 && hasil === 'gagal') {
                elStatus.textContent = 'Ini lebih lama dari biasanya…';
                elKet.textContent = 'Kartu Anda belum hilang. Kami masih mencoba menampilkannya.';
            }
            if (tunda !== null && detik >= tunda) {
                clearInterval(timer);
                location.href = hasilUrl + '/' + hasil;
            }
        }, 1000);
    </script>
@endsection