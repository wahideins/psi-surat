

@extends('warga.layouts.layoutsWarga')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/warga/detailSurat.css') }}">
@endpush

@section('content')

<div class="detail-wrapper">

    {{-- STATUS BELUM DISETUJUI --}}
    @if(isset($surat['status']) && $surat['status']== 'draft')
        <h1>Surat Masih dalam Tahap Draft</h1>
        <p>Ikuti Langkah - Langkah Berikut untuk Melanjutkan Proses:</p>
        <p>1. Unduh dan cetak surat yang telah dibuat</p>
        <p>2. Tanda Tangani Surat yang telah dicetak</p>
        <p>3. Scan surat yang telah Ditandatangani menggunakan aplikasi camscanner atau yang lain</p>
        <p>4. Pastikan tipe file berupa pdf.
        <p>5. Unggah hasil scan surat yang sudah bertanda tangan melalui form berikut:</p>

        <div class="upload-container">
        <h3>Unggah Surat yang Sudah Ditandatangani</h3>

            <form action="{{ route('warga.surat.uploadSigned', $surat['id']) }}" 
                method="POST" enctype="multipart/form-data">
                @csrf

                <input style="margin:20px;" type="file" name="signed_file" accept="application/pdf" required>

                <button type="submit" class="btn-primary" style="margin-top: 10px;">
                    Unggah Surat
                </button>
            </form>
        </div>

    @endif


    {{-- STATUS SUDAH DISETUJUI --}}
    @if(isset($surat['status']) && $surat['status'] === 'menunggu_persetujuan')
        <h1>Surat Berhasil Dikirim Menunggu Persetujuan RT/RW</h1>
        @if(isset($surat['diSetujuiRT']) && $surat['diSetujuiRT'] == true )
            <h1>Surat Sudah Diesetujui oleh RT</h1>
        @endif

        @if(isset($surat['diSetujuiRW']) && $surat['diSetujuiRW'] == true )
            <h1>Surat Sudah Diesetujui oleh RW</h1>
        @endif
    @endif

        @if(isset($surat['status']) && $surat['status'] === 'ditolak')
        <h1>Surat Ditolak dengan Alasan:</h1>
        <h2>{{ $surat['alasan_tolak'] }}</h2>
    @endif

    {{-- STATUS SUDAH DISETUJUI --}}
    @if(isset($surat['status']) && $surat['status'] === 'selesai')
        <h1>Surat disetujui RT dan RW</h1>
    @endif

    {{-- PDF Viewer --}}
    @if(!empty($surat['pdfUrl']))
        <iframe src="{{ $surat['pdfUrl'] }}" class="pdf-frame" frameborder="0"></iframe>
    @else
        <p>PDF tidak tersedia.</p>
    @endif

</div>


@endsection

