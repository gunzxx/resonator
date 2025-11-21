@extends('layouts.app')

@section('title', 'Detail Resonator')

{{-- Menambahkan kelas untuk background pada body --}}
@section('body_class', 'wuthering-wave-bg')
{{-- Menambahkan kelas untuk background pada navbar --}}
@section('nav_class', 'wuthering-wave-bg-nav')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-lg border-0 rounded-4 p-4 mx-auto resonator-form-card" style="max-width: 600px;">
                <h2 class="text-center mb-4">Detail Character</h2>
                {{-- Foto --}}
                <div class="d-flex justify-content-center mb-4">
                    @if ($resonator->foto)
                        <img src="{{ asset('storage/' . $resonator->foto) }}"
                             alt="{{ $resonator->nama }}"
                             class="rounded-circle"
                             style="width: 150px; height: 150px; object-fit: cover; border:4px solid #eee;">
                    @else
                        <img src="https://via.placeholder.com/150x150?text=No+Image"
                             alt="No Image"
                             class="rounded-circle"
                             style="width: 150px; height: 150px; object-fit: cover; border:4px solid #eee;">
                    @endif
                </div>

                {{-- Nama --}}
                <h4 class="text-center fw-bold mb-4" style="color: goldenrod;">
                    {{ $resonator->nama }}
                </h4>

                {{-- Detail informasi --}}
                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item">
                        <strong>ID:</strong> {{ $resonator->id }}
                    </li>
                    <li class="list-group-item">
                        <strong>Nama:</strong> {{ $resonator->nama }}
                    </li>
                    <li class="list-group-item">
                        <strong>Type:</strong> {{ $resonator->type ?? '-' }}
                    </li>
                    <li class="list-group-item">
                        <strong>Affiliation:</strong> {{ $resonator->affiliation ?? '-' }}
                    </li>
                    <li class="list-group-item">
                        <strong>Description:</strong> {{ $resonator->description ?? '-' }}
                    </li>
                </ul>

                {{-- Tombol aksi --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('resonators.index') }}" class="btn btn-secondary rounded-pill">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>

                    {{-- Tombol Edit --}}
                    <a href="{{ route('resonators.edit', $resonator) }}" class="btn btn-primary rounded-pill">
                        <i class="fas fa-edit"></i> Edit
                    </a>

                    {{-- Tombol Hapus pakai SweetAlert --}}
                    <form id="delete-form" action="{{ route('resonators.destroy', $resonator) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger rounded-pill" id="btn-delete">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Tambahkan CSS untuk animasi Fade-in */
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

    .resonator-form-card {
        animation: fadeInUp 0.8s ease-in-out forwards;
    }
</style>

{{-- SweetAlert untuk hapus --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('btn-delete').addEventListener('click', function(e) {
    e.preventDefault();
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: "Data ini akan dihapus permanen!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form').submit();
        }
    });
});
</script>
@endsection