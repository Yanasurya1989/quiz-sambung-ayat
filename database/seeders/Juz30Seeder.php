<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\QuranJuz30;

class Juz30Seeder extends Seeder
{
    public function run()
    {
        $path = storage_path('app');

        $files = File::files($path);

        foreach ($files as $file) {

            if (!str_contains($file->getFilename(), 'surah_')) {
                continue;
            }

            $json = json_decode(File::get($file), true);

            // VALIDASI STRUKTUR
            if (!isset($json['verse'])) {
                continue;
            }

            foreach ($json['verse'] as $key => $text) {

                // ambil nomor ayat dari "verse_1"
                $ayat = (int) str_replace('verse_', '', $key);

                // skip basmalah
                if ($ayat === 0) {
                    continue;
                }

                QuranJuz30::create([
                    'surah_number' => (int) $json['index'],
                    'surah_name'   => $json['name'],
                    'ayat_number'  => $ayat,
                    'text_ar'      => $text
                ]);
            }
        }

        $this->command->info('Seeder Juz 30 berhasil dijalankan');
    }
}
