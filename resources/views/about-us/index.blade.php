@extends('layouts.app')

@section('title', 'About Us - WillGarage')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about-us.css') }}">
@endpush

@section('content')
<div class="container-fluid px-0">
    <h2 class="h4 fw-bold text-wg-orange mb-4">About Us</h2>

    <div class="wg-card text-center py-4 px-3 mb-4">
        <img src="{{ asset('images/logo-wg-light.png') }}" alt="Logo WillGarage" class="img-fluid wg-about-hero-logo mb-2">
        <h3 class="h4 fw-bold text-wg-orange mb-2">Will Garage</h3>
        <p class="mb-0 fw-medium">
            Sistem Pencatatan dan<br>
            Penjadwalan Servis Kendaraan
        </p>
    </div>

    <div class="row g-4">
        @foreach ($developers as $dev)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="wg-card text-center h-100 d-flex flex-column align-items-center justify-content-center py-4">
                    <div class="wg-about-avatar mb-3">
                        <i class="bi bi-person"></i>
                    </div>
                    <h4 class="h6 fw-bold text-wg-orange mb-1">{{ $dev['name'] }}</h4>
                    <p class="small mb-1">NIM. {{ $dev['nim'] }} - {{ $dev['role'] }}</p>
                    <a href="{{ $dev['github'] }}" target="_blank" rel="noopener noreferrer" class="small wg-about-github">
                        {{ $dev['github'] }}
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection