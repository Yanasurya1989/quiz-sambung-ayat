<?php

namespace App\Http\Controllers;

use App\Models\QuranJuz30;
use Illuminate\Support\Facades\Storage;

class TajweedController extends Controller
{
    public function show($surah)
    {
        // Ambil ayat surah
        $ayat = QuranJuz30::where('surah_number', $surah)
            ->orderBy('ayat_number')
            ->get();

        // Ambil data tajwid
        $tajwid = json_decode(
            Storage::get("tajweed/{$surah}.json"),
            true
        );

        return view('tajweed.show', compact('ayat', 'tajwid'));
    }
}
