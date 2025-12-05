@extends('rtrw.rt.layouts')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/rtrw/suratMasuk.css') }}">
@endpush

@section('content')
<div class="header">
    <h2>Surat Masuk</h2>
</div>

<form method="GET" action="{{ route('suratMasukRt') }}" class="filter-section">
    <label>Status:</label>
    <select name="status" onchange="this.form.submit()">
        <option value="all" {{ $statusFilter=='all' ? 'selected' : '' }}>Semua</option>
        <option value="menunggu_persetujuan" {{ $statusFilter=='menunggu_persetujuan' ? 'selected' : '' }}>Menunggu</option>
        <option value="selesai" {{ $statusFilter=='selesai' ? 'selected' : '' }}>Disetujui</option>
        <option value="ditolak" {{ $statusFilter=='ditolak' ? 'selected' : '' }}>Ditolak</option>
    </select>
</form>

<div class="main">


    @if(!empty($surat) && count($surat) > 0)
        @foreach($surat as $id => $item)
            @php
                $suratUID = $item['suratUID'] ?? null;
                $nama = $item['dataPemohon']['nama'];
                $kategori = $item['kategori'] ?? 'Tidak diketahui';
                $tanggal = $item['tanggalPengajuan'] ?? '-';
                $status = $item['status'] ?? '-';
            @endphp

            <div class="surat-item">
                @if($suratUID)
                    <h3>Nama Pemohon: {{ $nama }}</h3>
                    <h3>
                        <a href="{{ route('rt.detailSurat', ['suratUID' => $suratUID]) }}">
                            {{ $kategori }}
                        </a>
                    </h3>
                @else
                    <h3>{{ $kategori }}</h3>
                @endif
                <p>Tanggal: 
                    {{ $tanggal ? \Carbon\Carbon::parse($tanggal)->format('d-m-Y') : '-' }}
                </p>


                <p>
                    Status: 
                    <span class="badge {{ strtolower($status) }}">
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </span>
                </p>
            </div>
        @endforeach
    @else
        <p>Belum ada surat yang diajukan.</p>
    @endif


{{ $surat->links('pagination.customrtrw') }}

</div>

@endsection
