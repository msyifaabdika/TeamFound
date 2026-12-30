<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $pageTitle = 'Profil Mahasiswa';

        return view('pages.profile', [
            'pageTitle' => $pageTitle
        ]);
    }
}
