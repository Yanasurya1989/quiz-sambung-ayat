<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuranJuz30 extends Model
{
    protected $table = 'quran_juz30';

    protected $fillable = [
        'surah_number',
        'surah_name',
        'ayat_number',
        'text_ar'
    ];
}
