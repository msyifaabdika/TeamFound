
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

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Upload gagal:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex align-items-center mb-4">

                @if ($profile && $profile->photo)
                    <img
                        src="{{ asset('storage/' . $profile->photo) }}"
                        alt="Foto Profil"
                        class="rounded-circle me-3"
                        style="width: 90px; height: 90px; object-fit: cover;"
                    >
                @else
                    <i class="bi bi-person-circle text-primary me-3"
                       style="font-size: 80px;"></i>
                @endif

                <div>
                    <h5 class="fw-bold mb-1">
                        {{ auth()->user()->name }}
                    </h5>
                    <p class="text-secondary mb-0">
                        {{ auth()->user()->email }}
                    </p>
                </div>

            </div>

            <hr>

            @if ($profile)
                <div class="mb-4">
                    <h5 class="fw-bold mb-3">Informasi Mahasiswa</h5>

                    <p class="mb-2">
                        <strong>Student ID:</strong>
                        {{ $profile->student_id ?? '-' }}
                    </p>

                    <p class="mb-2">
                        <strong>Universitas:</strong>
                        {{ $profile->university->name ?? '-' }}
                    </p>

                    <p class="mb-2">
                        <strong>Program Studi:</strong>
                        {{ $profile->major ?? '-' }}
                    </p>

                    <p class="mb-0">
                        <strong>Bio:</strong>
                        {{ $profile->bio ?? '-' }}
                    </p>
                </div>

                <hr>
            @endif

            <div>
                <h5 class="fw-bold mb-2">Ubah Foto Profil</h5>

                <p class="text-secondary">
                    Pilih foto terbaik untuk profil mahasiswa kamu.
                </p>

                <form
                    action="{{ route('profile.update') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="photo" class="form-label">
                            Pilih Foto
                        </label>

                        <input
                            type="file"
                            name="photo"
                            id="photo"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                            required
                        >

                        <small class="text-secondary">
                            Format JPG, JPEG, PNG, atau WebP. Maksimal 2 MB.
                        </small>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload me-1"></i>
                        Upload Foto
                    </button>
                </form>
            </div>

        </div>
    </div>

</section>

@endsection
