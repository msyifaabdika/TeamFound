@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Edit Proyek</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projects.update', $project) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input name="title" class="form-control" value="{{ old('title', $project->title) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" class="form-control" required>{{ old('description', $project->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input name="category" class="form-control" value="{{ old('category', $project->category) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Proyek</label>
            <input name="project_type" class="form-control" value="{{ old('project_type', $project->project_type) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Deadline</label>
            <input type="date" name="deadline" class="form-control"
                   value="{{ old('deadline', $project->deadline?->format('Y-m-d')) }}">
        </div>

        <button class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
