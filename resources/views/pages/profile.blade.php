@extends('layouts.app')

@section('title', $pageTitle . ' - TeamFound')

@section('content')

<section class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">{{ $pageTitle }}</h2>
        <p class="text-secondary">
            Kelola informasi profil mahasiswa TeamFound.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex align-items-center mb-4">
                <i class="bi bi-person-circle text-primary me-3"
                   style="font-size: 60px;"></i>

                <div>
                    <h5 class="fw-bold mb-1">Profil Mahasiswa</h5>
                    <p class="text-secondary mb-0">
                        Informasi akun mahasiswa TeamFound.
                    </p>
                </div>
            </div>

            <hr>

            <div class="bg-light rounded-3 p-4">
                <h5 class="fw-bold mb-2">
                    Selamat Datang di Halaman Profil!
                </h5>

                <p class="text-secondary mb-0">
                    Halaman ini akan digunakan untuk mengelola
                    identitas, keahlian, portofolio, dan ketersediaan
                    mahasiswa.
                </p>
            </div>

        </div>
    </div>

</section>

@endsection
