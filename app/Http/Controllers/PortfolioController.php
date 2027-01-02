<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    /**
     * Menampilkan daftar portofolio pengguna.
     */
    public function index(Request $request)
    {
        $portfolios = $request->user()
            ->portfolios()
            ->latest()
            ->paginate(10);

        return view('portfolios.index', compact('portfolios'));
    }

    /**
     * Menampilkan form tambah portofolio.
     */
    public function create()
    {
        return view('portfolios.create');
    }

    /**
     * Menyimpan portofolio baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $validated['image'] = $request->file('file')
            ->store('portfolios', 'public');

        unset($validated['file']);

        $request->user()->portfolios()->create($validated);

        return redirect()->route('portfolios.index')
            ->with('success', 'Portofolio berhasil ditambahkan.');
    }

    /**
     * Menghapus portofolio beserta file fisiknya.
     */
    public function destroy(Request $request, Portfolio $portfolio)
    {
        // Pastikan portofolio milik pengguna yang sedang login.
        abort_unless(
            $portfolio->user_id === $request->user()->id,
            403
        );

        // Hapus file dari penyimpanan jika tersedia.
        if ($portfolio->image) {
            Storage::disk('public')->delete($portfolio->image);
        }

        // Hapus data portofolio dari database.
        $portfolio->delete();

        return redirect()->route('portfolios.index')
            ->with('success', 'Portofolio berhasil dihapus.');
    }
}
