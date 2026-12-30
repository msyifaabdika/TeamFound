@extends('layouts.app')

@section('title', $pageTitle . ' - TeamFound')

@section('content')

<section class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="mb-4">
                <h2 class="fw-bold">{{ $pageTitle }}</h2>
                <p class="text-secondary">
                    Isi informasi proyek untuk mencari partner kolaborasi.
                </p>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Periksa kembali data berikut:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('projects.store') }}" method="POST">

                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nama Proyek
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Contoh: Aplikasi Manajemen Kampus">
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label">
                                Kategori Proyek
                            </label>

                            <select class="form-select"
                                    id="category"
                                    name="category">

                                <option value="">Pilih kategori</option>

                                <option value="Web Development"
                                    {{ old('category') == 'Web Development' ? 'selected' : '' }}>
                                    Web Development
                                </option>

                                <option value="Mobile Development"
                                    {{ old('category') == 'Mobile Development' ? 'selected' : '' }}>
                                    Mobile Development
                                </option>

                                <option value="UI/UX Design"
                                    {{ old('category') == 'UI/UX Design' ? 'selected' : '' }}>
                                    UI/UX Design
                                </option>

                                <option value="Data Science"
                                    {{ old('category') == 'Data Science' ? 'selected' : '' }}>
                                    Data Science
                                </option>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                Deskripsi Proyek
                            </label>

                            <textarea class="form-control"
                                      id="description"
                                      name="description"
                                      rows="4"
                                      placeholder="Jelaskan proyek yang ingin dikembangkan">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="members" class="form-label">
                                Jumlah Anggota yang Dibutuhkan
                            </label>

                            <input type="number"
                                   class="form-control"
                                   id="members"
                                   name="members"
                                   value="{{ old('members') }}"
                                   placeholder="Contoh: 3">
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">

                            <a href="{{ route('projects.index') }}"
                               class="btn btn-outline-secondary">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>
                                Simpan Proyek
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</section>

@endsection
