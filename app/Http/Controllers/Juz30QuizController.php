<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuranJuz30;
use Illuminate\Support\Facades\Storage;

class Juz30QuizController extends Controller
{
    public function index()
    {
        // INIT QUIZ
        if (!session()->has('quiz_order')) {
            $quizOrder = QuranJuz30::orderBy('surah_number')
                ->orderBy('ayat_number')
                ->get()
                ->pluck('id')
                ->shuffle()
                ->take(10)
                ->values()
                ->toArray();

            session([
                'quiz_order' => $quizOrder,
                'current' => 0,
                'score' => 0,
                'total' => 10
            ]);
        }

        $current = session('current');

        // JIKA SUDAH 10 SOAL → REKAP
        if ($current >= 10) {
            return redirect('/juz30/rekap');
        }

        $quizOrder = session('quiz_order');

        $soal = QuranJuz30::findOrFail($quizOrder[$current]);

        // JAWABAN BENAR = AYAT SELANJUTNYA
        $jawabanBenar = QuranJuz30::where('surah_number', $soal->surah_number)
            ->where('ayat_number', $soal->ayat_number + 1)
            ->first();

        if (!$jawabanBenar) {
            $jawabanBenar = QuranJuz30::where('id', '!=', $soal->id)
                ->inRandomOrder()
                ->first();
        }

        // JAWABAN SALAH
        $jawabanSalah = QuranJuz30::where('id', '!=', $jawabanBenar->id)
            ->inRandomOrder()
            ->limit(3)
            ->get();

        $options = $jawabanSalah->push($jawabanBenar)->shuffle();

        return view('juz30.quiz', compact(
            'soal',
            'options',
            'jawabanBenar'
        ));
    }

    public function check(Request $request)
    {
        $jawabanUser  = QuranJuz30::findOrFail($request->answer_id);
        $jawabanBenar = QuranJuz30::findOrFail($request->correct_id);

        $isCorrect = $jawabanUser->id === $jawabanBenar->id;

        if ($isCorrect) {
            session(['score' => session('score') + 1]);
        }

        $quizOrder = session('quiz_order');
        $current   = session('current');

        $soal = QuranJuz30::find($quizOrder[$current]);

        session(['current' => $current + 1]);

        return view('juz30.result', compact(
            'soal',
            'jawabanUser',
            'jawabanBenar',
            'isCorrect'
        ));
    }

    public function rekap()
    {
        return view('juz30.rekap', [
            'score' => session('score'),
            'total' => session('total')
        ]);
    }

    public function restart()
    {
        session()->forget(['quiz_order', 'current', 'score', 'total']);
        return redirect('/juz30');
    }
}
