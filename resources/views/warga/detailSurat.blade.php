@extends('warga.layouts.layoutsWarga')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/warga/dashboard.css') }}">

@endpush

@section('content')
@if(!empty($surat['pdfUrl']))
<iframe src="{{ $surat['pdfUrl'] ?? '#' }}" style="width:100%; height:100vh;" frameborder="0"></iframe>

@else
    <p>PDF tidak tersedia.</p>
@endif
@endsection
