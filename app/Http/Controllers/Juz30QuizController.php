<?php

namespace App\Http\Controllers;

use App\Models\QuranJuz30;
use Illuminate\Http\Request;

class Juz30QuizController extends Controller
{
    public function index(Request $request)
    {
        session()->put('total', 10);
        session()->put('current', session('current', 0));
        session()->put('score', session('score', 0));

        if (session('current') >= session('total')) {
            return redirect('/juz30/result-final');
        }

        $question = QuranJuz30::where('ayat_number', '>', 1)
            ->inRandomOrder()
            ->first();

        $correct = QuranJuz30::where('surah_number', $question->surah_number)
            ->where('ayat_number', $question->ayat_number + 1)
            ->first();

        $options = QuranJuz30::where('id', '!=', $correct->id)
            ->inRandomOrder()
            ->limit(3)
            ->get();

        $options->push($correct);
        $options = $options->shuffle();

        return view('juz30.quiz', compact(
            'question',
            'options'
        ));
    }

    public function check(Request $request)
    {
        $question = QuranJuz30::findOrFail($request->question_id);

        $correct = QuranJuz30::where('surah_number', $question->surah_number)
            ->where('ayat_number', $question->ayat_number + 1)
            ->first();

        $isCorrect = $request->answer_id == $correct->id;

        session()->increment('current');

        if ($isCorrect) {
            session()->increment('score', 10);
        }

        return view('juz30.result', [
            'question' => $question,
            'correct' => $correct,
            'userAnswer' => QuranJuz30::find($request->answer_id),
            'isCorrect' => $isCorrect
        ]);
    }
}
