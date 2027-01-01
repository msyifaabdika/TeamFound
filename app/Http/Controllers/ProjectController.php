<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('creator')->latest()->paginate(10);

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        // Sementara sebelum Modul 13 (auth): pakai user pertama
        $demoUser = User::query()->first();

        if (! $demoUser) {
            return back()->withInput()
                ->withErrors(['creator_id' => 'Belum ada user. Jalankan seeder dulu.']);
        }

        $validated['creator_id'] = $demoUser->id;
        $validated['status'] = 'open';

        $project = Project::create($validated);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Proyek berhasil ditambahkan.');
    }

    public function show(Project $project)
    {
        $project->load(['creator', 'teams', 'skills']);

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $project->update($request->validate($this->rules()));

        return redirect()->route('projects.show', $project)
            ->with('success', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['required', 'string', 'max:255'],
            'project_type' => ['required', 'string', 'max:255'],
            'deadline' => ['nullable', 'date'],
        ];
    }
}
