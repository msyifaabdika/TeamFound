
@extends('layouts.app')

@section('title', 'Portofolio - TeamFound')

@section('content')

<section class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Portofolio Saya</h2>
        <p class="text-secondary">
            Simpan dan tampilkan hasil karya serta proyek terbaikmu.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Proses gagal:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-5">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Tambah Portofolio</h5>

            <form
                action="{{ route('portfolios.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="mb-3">
                    <label for="title" class="form-label">
                        Judul Portofolio
                    </label>
                    <input
                        type="text"
                        name="title"
                        id="title"
                        class="form-control"
                        value="{{ old('title') }}"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">
                        Deskripsi
                    </label>
                    <textarea
                        name="description"
                        id="description"
                        class="form-control"
                        rows="3"
                    >{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="project_url" class="form-label">
                        Link Proyek (Opsional)
                    </label>
                    <input
                        type="url"
                        name="project_url"
                        id="project_url"
                        class="form-control"
                        value="{{ old('project_url') }}"
                        placeholder="https://contoh.com"
                    >
                </div>

                <div class="mb-3">
                    <label for="file" class="form-label">
                        File Portofolio
                    </label>
                    <input
                        type="file"
                        name="file"
                        id="file"
                        class="form-control"
                        accept=".pdf,.jpg,.jpeg,.png"
                        required
                    >
                    <small class="text-secondary">
                        Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                    </small>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-upload me-1"></i>
                    Simpan Portofolio
                </button>

            </form>

        </div>
    </div>

    <div class="mb-3">
        <h5 class="fw-bold">Daftar Portofolio</h5>
    </div>

    @forelse ($portfolios as $portfolio)

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body p-4">

                <h5 class="fw-bold">
                    {{ $portfolio->title }}
                </h5>

                <p class="text-secondary">
                    {{ $portfolio->description ?? 'Tidak ada deskripsi.' }}
                </p>

                @if ($portfolio->project_url)
                    <p>
                        <strong>Link Proyek:</strong>
                        <a href="{{ $portfolio->project_url }}"
                           target="_blank"
                           rel="noopener noreferrer">
                            Kunjungi Proyek
                        </a>
                    </p>
                @endif

                @if ($portfolio->image)
                    <p class="mb-2">
                        <strong>File Portofolio:</strong>
                    </p>

                    <a
                        href="{{ asset('storage/' . $portfolio->image) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-outline-primary btn-sm"
                    >
                        <i class="bi bi-file-earmark-arrow-down me-1"></i>
                        Lihat File
                    </a>
                @endif

                <p class="text-secondary small mt-3 mb-3">
                    Ditambahkan:
                    {{ $portfolio->created_at->format('d-m-Y H:i') }}
                </p>

                <form
                    action="{{ route('portfolios.destroy', $portfolio->id) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus portofolio ini beserta filenya?')"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash me-1"></i>
                        Hapus Portofolio
                    </button>
                </form>

            </div>
        </div>

    @empty

        <div class="alert alert-info">
            Belum ada portofolio. Silakan tambahkan portofolio pertamamu.
        </div>

    @endforelse

    <div class="mt-4">
        {{ $portfolios->links() }}
    </div>

</section>

@endsection
