@extends('warga.layouts.layoutsWarga')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/warga/riwayatSurat.css') }}">
@endpush

@section('content')
<div class="header">
    <h2>Riwayat & Status Surat</h2>
</div>

<div class="main">
    @if(!empty($surat) && count($surat) > 0)
        @foreach($surat as $id => $item)
            @php
                $suratUID = $item['suratUID'] ?? null;
                $kategori = $item['kategori'] ?? 'Tidak diketahui';
                $tanggal = $item['tanggalPengajuan'] ?? '-';
                $status = $item['status'] ?? '-';
            @endphp

            <div class="surat-item">
                @if($suratUID)
                    <h3>
                        <a href="{{ route('warga.detailSurat', ['suratUID' => $suratUID]) }}">
                            {{ $kategori }}
                        </a>
                    </h3>
                @else
                    <h3>{{ $kategori }}</h3>
                @endif
                <p>Tanggal: {{ $tanggal }}</p>
                <p>Status: {{ $status }}</p>
            </div>
        @endforeach
    @else
        <p>Belum ada surat yang diajukan.</p>
    @endif
</div>
@endsection
