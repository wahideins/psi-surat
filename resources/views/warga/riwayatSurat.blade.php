@extends('warga.layouts.layoutsWarga')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/warga/riwayatSurat.css') }}">
@endpush

@section('content')
<div class="header">
    <h2>Riwayat & Status Surat</h2>
</div>

{{-- =========================================================== --}}

{{-- =============== FILTER SECTION =============== --}}
<div class="filter-section">
    <form method="GET">
        <label for="status">Filter Status:</label>
        <select name="status" id="status" onchange="this.form.submit()">
            <option value="">Semua</option>
            <option value="draft" {{ $filterStatus == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="menunggu_persetujuan" {{ $filterStatus == 'menunggu_persetujuan' ? 'selected' : '' }}>Menunggu Persetujuan</option>
            <option value="ditolak" {{ $filterStatus == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            <option value="selesai" {{ $filterStatus == 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
    </form>
</div>


<div class="main">
    @if($surat->count() > 0)
        @foreach($surat as $item)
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

                <p>
                    Tanggal: 
                    {{ $tanggal ? \Carbon\Carbon::parse($tanggal)->format('d-m-Y') : '-' }}
                </p>

                <p>
                    Status: 
                    <span class="badge {{ strtolower($status) }}">
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </span>
                </p>

                <div class="btn-surat">

                <button class="btn-icon detail"
                    onclick="location.href='{{ route('warga.detailSurat', $suratUID) }}'">
                    <i class="fa-solid fa-file"></i> Detail Surat
                </button>


                @if($status == 'draft' or $status == 'ditolak')
                <form 
                    action="{{ route('warga.hapusSurat', ['suratUID' => $suratUID]) }}"
                    method="POST"
                    onsubmit="return confirm('Hapus surat ini?')">

                    @csrf
                    @method('DELETE')

                    <button class="btn-icon hapus" title="Hapus Surat">
                        <i class="fa-solid fa-trash"></i> Hapus Surat
                    </button>
                </form>
                @endif
                </div>


            </div>
        @endforeach
    @else
        <p>Belum ada surat yang diajukan.</p>
    @endif

    <div class="pagination-wrapper">
        {{ $surat->links('pagination::custom-warga') }}
    </div>
</div>

@endsection
