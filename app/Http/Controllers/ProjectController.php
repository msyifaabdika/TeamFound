<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProjectController extends Controller
{
    public function index()
    {
        $pageTitle = 'Daftar Proyek';

        $projects = [
            [
                'id' => 1,
                'name' => 'Pengembangan Website Kampus',
                'category' => 'Web Development',
                'university' => 'Telkom University',
                'members' => 3,
            ],
            [
                'id' => 2,
                'name' => 'Aplikasi Mobile Edukasi',
                'category' => 'Mobile Development',
                'university' => 'Universitas Indonesia',
                'members' => 4,
            ],
            [
                'id' => 3,
                'name' => 'Sistem Informasi Perpustakaan',
                'category' => 'Information System',
                'university' => 'Institut Teknologi Bandung',
                'members' => 2,
            ],
        ];

        return view('projects.index', compact(
            'pageTitle',
            'projects'
        ));
    }

    public function create()
    {
        $pageTitle = 'Buat Proyek';

        return view('projects.create', compact('pageTitle'));
    }

    public function store(Request $request)
    {
        $messages = [
            'required' => ':Attribute harus diisi.',
            'min' => ':Attribute minimal :min karakter.',
            'numeric' => ':Attribute harus berupa angka.',
        ];

        $validator = Validator::make($request->all(), [
            'name' => 'required|min:5',
            'category' => 'required',
            'description' => 'required|min:10',
            'members' => 'required|numeric|min:1',
        ], $messages);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        return response()->json([
            'message' => 'Validasi berhasil. Data proyek diterima.',
            'data' => $validator->validated(),
        ]);
    }

    public function show(string $id)
    {
        return 'Halaman detail proyek ' . $id;
    }

    public function edit(string $id)
    {
        return 'Halaman edit proyek ' . $id;
    }

    public function update(Request $request, string $id)
    {
        return 'Proyek ' . $id . ' berhasil diperbarui.';
    }

    public function destroy(string $id)
    {
        return 'Proyek ' . $id . ' berhasil dihapus.';
    }
}
