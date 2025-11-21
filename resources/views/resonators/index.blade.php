@extends('layouts.app')

@section('title', 'My Resonator List')

{{-- Tambahkan section ini untuk background Wuthering Wave --}}
@section('body_class', 'wuthering-wave-bg')
@section('nav_class', 'wuthering-wave-bg-nav')

@section('content')
{{-- Google Font Poppins --}}
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<div class="container mt-4">
    <div class="resonator-grid">
        @forelse ($resonators as $resonator)
            @php
                $img = $resonator->photo ?? $resonator->foto ?? null;
                $title = $resonator->name ?? $resonator->nama ?? 'Unnamed';
            @endphp

            <div class="card text-center shadow-sm border-0 rounded-4 p-3 resonator-card"
                 style="min-height: 370px;">

                {{-- Foto --}}
                <div class="d-flex justify-content-center mb-3">
                    @if ($img)
                        <img src="{{ asset('storage/' . $img) }}"
                             alt="{{ $title }}"
                             class="rounded-circle"
                             style="width: 100px; height: 100px; object-fit: cover; border:3px solid #eee;">
                    @else
                        <img src="https://via.placeholder.com/100x100?text=No+Image"
                             alt="No Image"
                             class="rounded-circle"
                             style="width: 100px; height: 100px; object-fit: cover; border:3px solid #eee;">
                    @endif
                </div>

                {{-- Nama --}}
                <h5 class="fw-bold mb-2 resonator-title">{{ $title }}</h5>

                {{-- Bintang kecil (menggunakan SVG) --}}
                <div class="mb-3 star-icons">
                    {{-- Ganti semua baris i dengan SVG di bawah ini --}}
                    <svg class="star-icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.691h4.167c.969 0 1.371 1.24.588 1.81l-3.376 2.454a1 1 0 00-.363 1.118l1.286 3.967c.3.921-.755 1.688-1.54 1.118l-3.376-2.454a1 1 0 00-1.176 0l-3.376 2.454c-.784.57-1.84-.197-1.54-1.118l1.286-3.967a1 1 0 00-.363-1.118L2.34 9.4c-.783-.57-.381-1.81.588-1.81h4.167a1 1 0 00.95-.691l1.286-3.967z"></path>
                    </svg>
                    <svg class="star-icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.691h4.167c.969 0 1.371 1.24.588 1.81l-3.376 2.454a1 1 0 00-.363 1.118l1.286 3.967c.3.921-.755 1.688-1.54 1.118l-3.376-2.454a1 1 0 00-1.176 0l-3.376 2.454c-.784.57-1.84-.197-1.54-1.118l1.286-3.967a1 1 0 00-.363-1.118L2.34 9.4c-.783-.57-.381-1.81.588-1.81h4.167a1 1 0 00.95-.691l1.286-3.967z"></path>
                    </svg>
                    <svg class="star-icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.691h4.167c.969 0 1.371 1.24.588 1.81l-3.376 2.454a1 1 0 00-.363 1.118l1.286 3.967c.3.921-.755 1.688-1.54 1.118l-3.376-2.454a1 1 0 00-1.176 0l-3.376 2.454c-.784.57-1.84-.197-1.54-1.118l1.286-3.967a1 1 0 00-.363-1.118L2.34 9.4c-.783-.57-.381-1.81.588-1.81h4.167a1 1 0 00.95-.691l1.286-3.967z"></path>
                    </svg>
                    <svg class="star-icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.691h4.167c.969 0 1.371 1.24.588 1.81l-3.376 2.454a1 1 0 00-.363 1.118l1.286 3.967c.3.921-.755 1.688-1.54 1.118l-3.376-2.454a1 1 0 00-1.176 0l-3.376 2.454c-.784.57-1.84-.197-1.54-1.118l1.286-3.967a1 1 0 00-.363-1.118L2.34 9.4c-.783-.57-.381-1.81.588-1.81h4.167a1 1 0 00.95-.691l1.286-3.967z"></path>
                    </svg>
                    <svg class="star-icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.691h4.167c.969 0 1.371 1.24.588 1.81l-3.376 2.454a1 1 0 00-.363 1.118l1.286 3.967c.3.921-.755 1.688-1.54 1.118l-3.376-2.454a1 1 0 00-1.176 0l-3.376 2.454c-.784.57-1.84-.197-1.54-1.118l1.286-3.967a1 1 0 00-.363-1.118L2.34 9.4c-.783-.57-.381-1.81.588-1.81h4.167a1 1 0 00.95-.691l1.286-3.967z"></path>
                    </svg>
                </div>

                {{-- Tombol Detail --}}
                <a href="{{ route('resonators.show', $resonator) }}" class="btn btn-primary rounded-pill w-100">
                    Detail Character
                </a>
            </div>
        @empty
            <p class="text-center">Belum ada resonator ditambahkan.</p>
        @endforelse
    </div>
</div>

<style>
    /* Styling Grid + Font Poppins */
    .resonator-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        align-items: start;
    }

    .resonator-card,
    .resonator-card * {
        font-family: 'Poppins', sans-serif;
    }

    .resonator-title {
        color: goldenrod;
        font-weight: 600;
    }

    .star-icons {
        color: #FFD700;
        font-size: 13px;
    }

    /* SVG Styling */
    .star-icon {
        width: 13px;
        height: 13px;
    }

    /* Efek Fade-in dan Animasi Masuk */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .resonator-card {
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        opacity: 0;
        animation: fadeIn 0.8s ease-in-out forwards;
    }

    .resonator-card:hover {
    transform: translateY(-5px) !important;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
}
    
    /* Penundaan (delay) untuk setiap kartu */
    .resonator-card:nth-child(1) { animation-delay: 0.1s; }
    .resonator-card:nth-child(2) { animation-delay: 0.2s; }
    .resonator-card:nth-child(3) { animation-delay: 0.3s; }
    .resonator-card:nth-child(4) { animation-delay: 0.4s; }
    .resonator-card:nth-child(5) { animation-delay: 0.5s; }
    .resonator-card:nth-child(6) { animation-delay: 0.6s; }
    .resonator-card:nth-child(7) { animation-delay: 0.7s; }
    .resonator-card:nth-child(8) { animation-delay: 0.8s; }
    .resonator-card:nth-child(9) { animation-delay: 0.9s; }
    .resonator-card:nth-child(10) { animation-delay: 1.0s; }
    /* Tambahkan lebih banyak jika Anda punya lebih dari 10 kartu */

    /* Responsive: tablet 2 kolom, hp 1 kolom */
    @media (max-width: 992px) {
        .resonator-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .resonator-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection