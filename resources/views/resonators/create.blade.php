@extends('layouts.app')

{{-- Menambahkan kelas untuk background pada body --}}
@section('body_class', 'wuthering-wave-bg')
{{-- Menambahkan kelas untuk background pada navbar --}}
@section('nav_class', 'wuthering-wave-bg-nav')

@section('content')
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


    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card shadow-lg border-0 rounded-4 resonator-form-card">
                    <div class="card-header bg-primary text-white text-center rounded-top-4 py-3">
                        <h4><i class="fas fa-plus-circle me-2"></i>Tambah Resonator</h4>
                    </div>
                    <div class="card-body px-5 py-4">
                        <form id="resonatorForm" action="{{ route('resonators.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            {{-- AES KEY & IV --}}
                            <input type="hidden" id="secretKey" value="{{ env('AES_KEY') }}">
                            <input type="hidden" id="ivKey" value="{{ env('AES_IV') }}">

                            {{-- Foto --}}
                            <div class="mb-4">
                                <label for="foto" class="form-label fw-bold">
                                    <i class="fas fa-image me-2"></i>Foto
                                </label>
                                <input type="file" name="foto" id="foto" class="form-control form-control-lg">
                            </div>

                            {{-- Nama --}}
                            <div class="mb-4">
                                <label for="nama" class="form-label fw-bold">
                                    <i class="fas fa-user me-2"></i>Nama
                                </label>
                                <input type="text" name="nama" id="nama" class="form-control form-control-lg"
                                    placeholder="Masukkan nama resonator">
                            </div>

                            {{-- Type --}}
                            <div class="mb-4">
                                <label for="type" class="form-label fw-bold">
                                    <i class="fas fa-shapes me-2"></i>Type
                                </label>
                                <input type="text" name="type" id="type" class="form-control form-control-lg"
                                    placeholder="Masukkan tipe resonator">
                            </div>

                            {{-- Affiliation --}}
                            <div class="mb-4">
                                <label for="affiliation" class="form-label fw-bold">
                                    <i class="fas fa-users me-2"></i>Affiliation
                                </label>
                                <input type="text" name="affiliation" id="affiliation"
                                    class="form-control form-control-lg" placeholder="Masukkan affiliation">
                            </div>

                            {{-- Description --}}
                            <div class="mb-4">
                                <label for="description" class="form-label fw-bold">
                                    <i class="fas fa-align-left me-2"></i>Description
                                </label>
                                <textarea name="description" id="description" class="form-control form-control-lg" rows="6"
                                    placeholder="Tulis deskripsi resonator..."></textarea>
                            </div>

                            {{-- Tombol --}}
                            <div class="text-center">
                                <button type="submit" class="btn btn-success btn-lg px-5">
                                    <i class="fas fa-save me-2"></i>Simpan
                                </button>
                                <a href="{{ route('resonators.index') }}" class="btn btn-secondary btn-lg px-5 ms-2">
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
    {{-- SweetAlert2 --}}
    <script src="/script/crypto.js"></script>
    <script src="/script/sa2/sa2.js"></script>
    <script>
        const secretKey = CryptoJS.enc.Utf8.parse(document.getElementById("secretKey").value);
        const ivKey = CryptoJS.enc.Utf8.parse(document.getElementById("ivKey").value);
        // console.log(secretKey, ivKey);

        function encryptAES(plainText){
            return CryptoJS.AES.encrypt(plainText, secretKey, {iv: ivKey, mode: CryptoJS.mode.CBC, padding:CryptoJS.pad.Pkcs7}).toString()
        }

        document.addEventListener('DOMContentLoaded', function(e) {
            document.getElementById('resonatorForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                let foto = document.getElementById('foto').value;
                let nama = document.getElementById('nama').value.trim();
                let type = document.getElementById('type').value.trim();
                let affiliation = document.getElementById('affiliation').value.trim();
                let description = document.getElementById('description').value.trim();
                
                // enkripsi data
                document.getElementById('nama').value = encryptAES(document.getElementById('nama').value.trim())
                document.getElementById('type').value = encryptAES(document.getElementById('type').value.trim())
                document.getElementById('affiliation').value = encryptAES(document.getElementById('affiliation').value.trim())
                document.getElementById('description').value = encryptAES(document.getElementById('description').value.trim())

                // validasi kosong
                if (!foto || !nama || !type || !affiliation || !description) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Semua field wajib diisi!',
                    });
                    return;
                }

                // konfirmasi submit
                Swal.fire({
                    title: 'Yakin ingin menambahkan resonator?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Simpan!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // tampilkan loading spinner
                        Swal.fire({
                            title: 'Mengenkripsi data...',
                            text: 'Mohon tunggu sebentar',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // delay dikit biar spinner sempet muncul
                        setTimeout(() => {
                            e.target.submit();
                        }, 1000);
                    }
                });
            });
        });
    </script>
@endsection
