@extends('kelurahan.layoutsKelurahan')

@section('content')
<div class="container-rtrw">
    <h1>Kelola RT/RW</h1>
    <p>Pilih salah satu nomor RT atau RW untuk menetapkan ketua.</p>

    {{-- == == == BAGIAN RT == == == --}}
    <div class="judul">
        <h1>RT</h1>
    </div>

    <div class="grid">
        @for ($i = 1; $i <= 37; $i++)
            <div class="rtrw-card nomor-rt {{ isset($dataRT[$i]['nama']) ? 'aktif' : '' }}"
                data-nomor="{{ $i }}"
                data-tipe="rt"
                data-nama="{{ $dataRT[$i]['nama'] ?? '' }}">
                <h3>RT {{ $i }}</h3>
                <p>{{ $dataRT[$i]['nama'] ?? 'Belum ditetapkan' }}</p>
            </div>
        @endfor
    </div>

    {{-- == == == BAGIAN RW == == == --}}
    <div class="judul">
        <h1>RW</h1>
    </div>

    <div class="grid">
        @for ($i = 1; $i <= 10; $i++)
            <div class="rtrw-card nomor-rw {{ isset($dataRW[$i]['nama']) ? 'aktif' : '' }}"
                data-nomor="{{ $i }}"
                data-tipe="rw"
                data-nama="{{ $dataRW[$i]['nama'] ?? '' }}">
                <h3>RW {{ $i }}</h3>
                <p>{{ $dataRW[$i]['nama'] ?? 'Belum ditetapkan' }}</p>
            </div>
        @endfor
    </div>

</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/kelurahan/kelolaRTRW.css') }}">
@endpush

@include('kelurahan.partials.modalRTRW')

@push('scripts')
<script src="{{ asset('js/kelurahan/kelolartrw.js') }}"></script>
@endpush
