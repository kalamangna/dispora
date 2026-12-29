<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\View\View;

class PagesController extends Controller
{
    public function profile(): View
    {
        $pages = Page::query()
            ->whereIn('group', ['profil', 'arsip'])
            ->orderByRaw("CASE WHEN slug = 'visi-misi' THEN 0 ELSE 1 END")
            ->get();

        return view('portal.pages.profile', [
            'pages' => $pages,
        ]);
    }

    public function documents(): View
    {
        $pages = Page::query()
            ->where('group', 'dokumen')
            ->orderByDesc('updated_at_source')
            ->get();

        return view('portal.pages.documents', [
            'pages' => $pages,
        ]);
    }
}
