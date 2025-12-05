@extends('rtrw.rw.layouts')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/rtrw/detailSurat.css') }}">
@endpush

@section('content')

<div class="detail-wrapper">

    {{-- STATUS BELUM DISETUJUI --}}
    @if(isset($surat['diSetujuiRW']) && $surat['diSetujuiRW'] === false && $surat['status']== 'menunggu_persetujuan')

        <h1>Surat Masih Belum Disetujui oleh RW</h1>
        <p>Anda bisa menyetujui surat ini menggunakan tombol berikut:</p>

        <div class="btn-status">
        <form action="{{ route('surat.rw.acc', $surat['suratUID']) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn-acc">✔ Setujui</button>
        </form>

        {{-- Tombol Tolak --}}
        <button onclick="toggleTolakForm('{{ $surat['suratUID'] }}')" class="btn-tolak">
            ✖ Tolak
        </button>
        </div>

        {{-- Tombol ACC --}}


        {{-- FORM Tolak --}}
        <div id="form-tolak-{{ $surat['suratUID'] }}" class="form-tolak-box hidden">
            <form action="{{ route('surat.rw.tolak', $surat['suratUID']) }}" method="POST">
                @csrf
                <textarea name="alasan_tolak" rows="3" placeholder="Masukkan alasan penolakan..." required></textarea>

                <button type="submit" class="btn-kirim-tolak">Kirim Penolakan</button>
            </form>
        </div>

    @endif


    {{-- STATUS DITOLAK --}}
    @if(isset($surat['status']) && $surat['status'] === 'ditolak')
        <h1>Surat Ini Ditolak dengan Alasan</h1>
        <p>{{ $surat['alasan_tolak'] }}</p>
    @endif

    @if(isset($surat['diSetujuiRW']) && $surat['diSetujuiRW'] === true && $surat['diSetujuiRT'] == false)
        <h1>Surat Ini Anda Setujui dan Masih Menunggu Persetujuan RT</h1>
    @endif

    @if(isset($surat['status']) && $surat['status'] === 'selesai')
        <h1>Surat Ini Telah Disetujui oleh RT dan RW</h1>
    @endif

    {{-- PDF Viewer --}}
    @if(!empty($surat['pdfUrl']))
        <iframe src="{{ $surat['pdfUrl'] }}" class="pdf-frame" frameborder="0"></iframe>
    @else
        <p>PDF tidak tersedia.</p>
    @endif

</div>

<script>
function toggleTolakForm(id) {
    let el = document.getElementById("form-tolak-" + id);
    el.classList.toggle("hidden");
}
</script>

@endsection
