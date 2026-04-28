@extends('layouts.camaba')

@section('title', $judul ?? 'Coming Soon')

@section('content')
    <div class="text-center py-5">
        <i class="dw dw-watch text-primary" style="font-size: 96px; opacity: 0.4;"></i>
        <h2 class="mt-3 text-primary">{{ $judul ?? 'Coming Soon' }}</h2>
        <p class="text-muted">Halaman ini sedang dalam pengembangan.</p>
        <a href="{{ route('camaba.dashboard') }}" class="btn btn-primary mt-3">
            <i class="dw dw-left-arrow"></i> Kembali ke Dashboard
        </a>
    </div>
@endsection
