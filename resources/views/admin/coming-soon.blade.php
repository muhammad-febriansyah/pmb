@extends('layouts.admin')

@section('title', 'Coming Soon')

@section('content')
    <div class="pd-20 card-box mb-30 text-center">
        <div class="py-5">
            <i class="dw dw-clock-1 font-48 text-primary mb-3"></i>
            <h2 class="h4">Modul Sedang Dikembangkan</h2>
            <p class="text-muted">Halaman ini akan segera tersedia pada phase pengembangan berikutnya.</p>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary mt-3">Kembali ke Dashboard</a>
        </div>
    </div>
@endsection
