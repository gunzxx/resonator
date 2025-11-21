@extends('layouts.app')

@section('title', $worldContent['title'])

{{-- Tambahkan section ini untuk background Wuthering Wave --}}
@section('body_class', 'wuthering-wave-bg')
@section('nav_class', 'wuthering-wave-bg-nav')

@section('content')
{{-- Google Font Poppins --}}
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<div class="container mt-4">
    <div class="resonator-grid">
        @foreach ($worldContent['sections'] as $section)
            <div class="card text-center shadow-sm border-0 rounded-4 p-3 resonator-card"
                 style="min-height: 370px;">

                {{-- Foto / Ilustrasi --}}
                <div class="d-flex justify-content-center mb-3">
                    @if (isset($section['image']))
                        <img src="{{ asset($section['image']) }}"
                             alt="{{ $section['heading'] }}"
                             class="rounded-circle"
                             style="width: 100px; height: 100px; object-fit: cover; border:3px solid #eee;">
                    @else
                        {{-- Jika tidak ada foto, tampilkan placeholder --}}
                        <img src="https://via.placeholder.com/100x100?text={{ urlencode($section['heading']) }}"
                             alt="{{ $section['heading'] }}"
                             class="rounded-circle"
                             style="width: 100px; height: 100px; object-fit: cover; border:3px solid #eee;">
                    @endif
                </div>

                {{-- Nama Kota / Sub-judul --}}
                <h5 class="fw-bold mb-2 resonator-title">{{ $section['heading'] }}</h5>

                {{-- Deskripsi --}}
                <p class="mb-3 text-muted">{{ Str::limit($section['text'], 100) }}</p>

                {{-- Tombol Detail --}}
                <a href="{{ $section['url'] }}" class="btn btn-primary rounded-pill w-100" target="_blank">
                    Lihat Detail
                </a>
            </div>
        @endforeach
    </div>
</div>

<style>
    /* Styling Grid + Font Poppins */
    .resonator-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr); /* 3 kolom untuk World */
        gap: 20px;
        align-items: start;
    }

    .resonator-card,
    .resonator-card * {
        font-family: 'Poppins', sans-serif;
    }

    .resonator-title {
        color: #2c3e50;
        font-weight: 600;
    }

    /* Efek Fade-in dan Animasi Masuk */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .resonator-card {
        opacity: 0; /* Mulai dengan transparan */
        animation: fadeInUp 0.8s ease-in-out forwards;
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }

    .resonator-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    /* Penundaan (delay) untuk setiap kartu */
    .resonator-card:nth-child(1) { animation-delay: 0.1s; }
    .resonator-card:nth-child(2) { animation-delay: 0.2s; }
    .resonator-card:nth-child(3) { animation-delay: 0.3s; }
    .resonator-card:nth-child(4) { animation-delay: 0.4s; }
    .resonator-card:nth-child(5) { animation-delay: 0.5s; }
    /* Tambahkan lebih banyak jika ada lebih dari 5 kartu */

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