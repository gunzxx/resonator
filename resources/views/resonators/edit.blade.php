@extends('layouts.app')

@section('title', 'Edit Resonator')

{{-- Menambahkan kelas untuk background pada body --}}
@section('body_class', 'wuthering-wave-bg')
{{-- Menambahkan kelas untuk background pada navbar --}}
@section('nav_class', 'wuthering-wave-bg-nav')

@section('content')
    {{-- import font poppins --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* set semua teks form ke poppins */
        label,
        input,
        textarea,
        .form-control,
        .btn {
            font-family: 'Poppins', sans-serif !important;
        }

        /* Animasi Fade-in */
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

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card shadow-lg border-0 rounded-4 resonator-form-card">
                    <div class="card-header bg-primary text-white rounded-top-4 text-center py-3">
                        <h4 class="mb-0 fw-bold" style="letter-spacing:1px; font-family:'Poppins',sans-serif;">
                            <i class="fas fa-edit"></i> Edit Resonator
                        </h4>
                    </div>

                    <div class="card-body px-5 py-4">
                        <form id="editForm" action="{{ route('resonators.update', $resonator) }}" method="POST"
                            enctype="multipart/form-data" novalidate>
                            @csrf
                            @method('PUT')

                            {{-- AES KEY & IV --}}
                            <input type="hidden" id="secretKey" value="{{ env('AES_KEY') }}">
                            <input type="hidden" id="ivKey" value="{{ env('AES_IV') }}">

                            {{-- Foto --}}
                            <div class="mb-4">
                                <label for="foto" class="form-label fw-bold">
                                    <i class="fas fa-image me-2"></i>Foto (Opsional)
                                </label>
                                <input type="file" class="form-control form-control-lg" id="foto" name="foto">
                                @if ($resonator->foto)
                                    <small class="text-muted d-block mt-2">
                                        Foto saat ini:
                                    </small>
                                    <img src="{{ asset('storage/' . $resonator->foto) }}" alt="Current Photo"
                                        class="img-thumbnail mt-2" style="max-width: 150px;">
                                @else
                                    <small class="text-muted d-block mt-1">Belum ada foto yang diunggah.</small>
                                @endif
                            </div>

                            {{-- Nama --}}
                            <div class="mb-4">
                                <label for="nama" class="form-label fw-bold">
                                    <i class="fas fa-user me-2"></i>Nama
                                </label>
                                <input type="text" class="form-control form-control-lg" id="nama" name="nama"
                                    placeholder="Masukkan nama resonator" value="{{ old('nama', $resonator->nama) }}">
                            </div>

                            {{-- Type --}}
                            <div class="mb-4">
                                <label for="type" class="form-label fw-bold">
                                    <i class="fas fa-shapes me-2"></i>Type
                                </label>
                                <input type="text" class="form-control form-control-lg" id="type" name="type"
                                    placeholder="Masukkan tipe resonator" value="{{ old('type', $resonator->type) }}">
                            </div>

                            {{-- Affiliation --}}
                            <div class="mb-4">
                                <label for="affiliation" class="form-label fw-bold">
                                    <i class="fas fa-users me-2"></i>Affiliation
                                </label>
                                <input type="text" class="form-control form-control-lg" id="affiliation"
                                    name="affiliation" placeholder="Masukkan affiliation"
                                    value="{{ old('affiliation', $resonator->affiliation) }}">
                            </div>

                            {{-- Description --}}
                            <div class="mb-4">
                                <label for="description" class="form-label fw-bold">
                                    <i class="fas fa-align-left me-2"></i>Description
                                </label>
                                <textarea class="form-control form-control-lg" id="description" name="description" rows="6"
                                    placeholder="Tulis deskripsi resonator...">{{ old('description', $resonator->description) }}</textarea>
                            </div>

                            {{-- Tombol --}}
                            <div class="text-center">
                                <button type="submit" class="btn btn-success btn-lg px-5">
                                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                                </button>
                                <a href="{{ route('resonators.show', $resonator) }}"
                                    class="btn btn-secondary btn-lg px-5 ms-2">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection



@section('script')
    {{-- SweetAlert --}}
    <script src="/script/crypto.js"></script>
    <script src="/script/sa2/sa2.js"></script>
    
    <script>
        const secretKey = CryptoJS.enc.Utf8.parse(document.getElementById("secretKey").value);
        const ivKey = CryptoJS.enc.Utf8.parse(document.getElementById("ivKey").value);

        function encryptAES(plainText){
            return CryptoJS.AES.encrypt(plainText, secretKey, {iv: ivKey, mode: CryptoJS.mode.CBC, padding:CryptoJS.pad.Pkcs7}).toString()
        }

        document.getElementById('editForm').addEventListener('submit', function(e) {
            e.preventDefault();

            let nama = document.getElementById('nama').value.trim();
            let type = document.getElementById('type').value.trim();
            let affiliation = document.getElementById('affiliation').value.trim();
            let description = document.getElementById('description').value.trim();

            document.getElementById('nama').value = encryptAES(document.getElementById('nama').value.trim())
            document.getElementById('type').value = encryptAES(document.getElementById('type').value.trim())
            document.getElementById('affiliation').value = encryptAES(document.getElementById('affiliation').value.trim())
            document.getElementById('description').value = encryptAES(document.getElementById('description').value.trim())

            // cek field kosong
            if (nama === '' || type === '' || affiliation === '' || description === '') {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Semua field kecuali foto wajib diisi!'
                });
                return;
            }

            // konfirmasi sebelum submit
            Swal.fire({
                title: 'Yakin ingin simpan perubahan?',
                text: "Data akan diperbarui sesuai input.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, simpan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    e.target.submit();
                }
            });
        });
    </script>
@endsection
