@extends('layouts.app')

@section('content')
<div class="container py-4">
    <a href="{{ route('projects.index') }}">← Kembali</a>
    <h1 class="mt-3">{{ $project->title }}</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <p>{{ $project->description }}</p>
    <p><strong>Kategori:</strong> {{ $project->category }}</p>
    <p><strong>Jenis:</strong> {{ $project->project_type }}</p>
    <p><strong>Deadline:</strong> {{ $project->deadline?->format('d-m-Y') ?? '-' }}</p>
    <p><strong>Status:</strong> {{ $project->status }}</p>
    <p><strong>Dibuat oleh:</strong> {{ $project->creator?->name ?? '-' }}</p>

    <a href="{{ route('projects.edit', $project) }}" class="btn btn-warning">Edit</a>

    <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline"
          onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger">Hapus</button>
    </form>
</div>
@endsection
