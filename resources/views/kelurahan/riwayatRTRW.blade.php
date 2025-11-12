@extends('kelurahan.layoutsKelurahan')

@section('title', 'Riwayat RT/RW')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/kelurahan/riwayatRTRW.css') }}">
@endpush

@section('content')
<div class="container-riwayat">
    <h1>Riwayat Jabatan RT/RW</h1>

    {{-- === BAGIAN RT === --}}
    <div class="section">
        <h2>Riwayat RT</h2>
        @if(count($riwayatRT) > 0)
        <table class="tabel-riwayat">
            <thead>
                <tr>
                    <th>Nomor RT</th>
                    <th>Nama Lama</th>
                    <th>Digantikan Oleh</th>
                    <th>Periode Mulai</th>
                    <th>Periode Akhir</th>
                    <th>Tanggal Diganti</th>
                </tr>
            </thead>
            <tbody>
                @foreach($riwayatRT as $r)
                <tr>
                    <td>{{ $r['nomor_rt'] ?? '-' }}</td>
                    <td>{{ $r['nama'] ?? '-' }}</td>
                    <td>{{ $r['nama_pengganti'] ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($r['periode_mulai'])->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($r['periode_akhir'])->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($r['created_at'])->format('d M Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
            <p>Tidak ada riwayat RT.</p>
        @endif
    </div>

    {{-- === BAGIAN RW === --}}
    <div class="section">
        <h2>Riwayat RW</h2>
        @if(count($riwayatRW) > 0)
        <table class="tabel-riwayat">
            <thead>
                <tr>
                    <th>Nomor RW</th>
                    <th>Nama Lama</th>
                    <th>Digantikan Oleh</th>
                    <th>Periode Mulai</th>
                    <th>Periode Akhir</th>
                    <th>Tanggal Diganti</th>
                </tr>
            </thead>
            <tbody>
                @foreach($riwayatRW as $r)
                <tr>
                    <td>{{ $r['nomor_rw'] ?? '-' }}</td>
                    <td>{{ $r['nama'] ?? '-' }}</td>
                    <td>{{ $r['nama_pengganti'] ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($r['periode_mulai'])->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($r['periode_akhir'])->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($r['created_at'])->format('d M Y H:i') }}</td>

                </tr>
                @endforeach
            </tbody>
        </table>
        @else
            <p>Tidak ada riwayat RW.</p>
        @endif
    </div>
</div>
@endsection
