@extends('kelurahan.layoutsKelurahan')

@section('title')
Daftar RW Aktif
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/kelurahan/daftarWarga.css') }}">
@endpush

@section('content')
<div class="judul">
    <h1>Daftar RW Aktif</h1>
</div>

<div class="daftar-rt">
    @forelse($rwAktif as $rw)
        <h1>
            RW {{ $rw['nomor_rw'] ?? '-' }}:
            @if(!empty($rw['uid']))
                <a href="{{ route('detailWarga', ['uid' => $rw['uid']]) }}">
                    {{ $rw['nama'] ?? '-' }}
                </a>
            @else
                <span>{{ $rw['nama'] ?? 'Belum ditetapkan' }}</span>
            @endif
        </h1>
    @empty
        <h1>Tidak Ada RW Aktif</h1>
    @endforelse
</div>
@endsection
