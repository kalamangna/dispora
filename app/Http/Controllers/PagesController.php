<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class PagesController extends Controller
{
    public function profile(): View
    {
        $pages = Page::query()
            ->published()
            ->whereIn('group', ['profil', 'arsip'])
            ->orderByRaw("CASE slug
                WHEN 'visi-misi' THEN 0
                WHEN 'tugas-pokok-dan-fungsi' THEN 1
                WHEN 'struktur-organisasi' THEN 2
                WHEN 'sejarah-singkat' THEN 3
                WHEN 'maklumat-pelayanan' THEN 4
                ELSE 5
            END")
            ->orderBy('title')
            ->get();

        return view('portal.pages.profile', [
            'pages' => $pages,
        ]);
    }
}
