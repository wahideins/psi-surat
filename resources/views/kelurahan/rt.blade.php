@extends('kelurahan.layoutsKelurahan')

@section('title')
Daftar RT Aktif
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/kelurahan/daftarWarga.css') }}">
@endpush

@section('content')
<div class="judul">
    <h1>Daftar RT Aktif</h1>
</div>

<div class="daftar-rt">
    @forelse($rtAktif as $rt)
        <h1>
            RT {{ $rt['nomor_rt'] ?? '-' }}:
            @if(!empty($rt['uid']))
                <a href="{{ route('detailWarga', ['uid' => $rt['uid']]) }}">
                    {{ $rt['nama'] ?? '-' }}
                </a>
            @else
                <span>{{ $rt['nama'] ?? 'Belum ditetapkan' }}</span>
            @endif
        </h1>
    @empty
        <h1>Tidak Ada RT Aktif</h1>
    @endforelse
</div>
@endsection
