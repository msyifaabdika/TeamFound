@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Daftar Proyek</h1>
        <a href="{{ route('projects.create') }}" class="btn btn-primary">Tambah Proyek</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @forelse ($projects as $project)
        <div class="card mb-3">
            <div class="card-body">
                <h5>{{ $project->title }}</h5>
                <p>{{ $project->description }}</p>
                <p class="mb-1">Kategori: {{ $project->category }}</p>
                <p class="mb-1">Jenis: {{ $project->project_type }}</p>

                <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-secondary">Edit</a>

                <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <p>Belum ada proyek.</p>
    @endforelse

    {{ $projects->links() }}
</div>
@endsection
