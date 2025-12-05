@extends('warga.layouts.layoutsWarga')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/warga/anggotaKeluarga.css') }}">
@endpush

@section('content')
<div class="content-wrapper">

    <div class="header-top">
        <h2>Daftar Anggota Keluarga</h2>

        <a href="{{ route('warga.tambahKeluarga') }}" class="btn-primary">
            + Tambah Anggota
        </a>
    </div>

    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Tanggal Lahir</th>
                    <th>Hubungan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($anggota as $item)
                    <tr>
                        <td>{{ $item['nama'] ?? '-' }}</td>
                        <td>{{ $item['nik'] ?? '-' }}</td>
                        <td>{{ $item['tanggalLahir'] ?? '-' }}</td>
                        <td>
                            <span class="badge">{{ $item['statusDiKeluarga'] ?? '-' }}</span>
                        </td>
                        <td>
                            <div class="btn-aksi">
                            <form 
                                action="{{ route('keluarga.delete', ['uid' => $item['uid'], 'nik' => $item['uid']]) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus anggota keluarga ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn-icon" title="Hapus Anggota">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>

                            <div class="btn-detail">
                                <a title="Detail" href="{{route('biodataKeluarga', ['uid'=>$item['uid']])}}"><i class="btn-icon fa-solid fa-file"></i></a>
                            </div>
                            </div>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada anggota keluarga
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
