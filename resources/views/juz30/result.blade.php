<h2>{{ $isCorrect ? '✅ BENAR' : '❌ SALAH' }}</h2>

<p>Jawaban kamu:</p>
<div style="font-size:26px; direction:rtl;">{{ $userAnswer->text_ar }}</div>

<p>Jawaban benar:</p>
<div style="font-size:26px; direction:rtl;">{{ $correct->text_ar }}</div>

<p>Skor: {{ session('score') }}</p>

<a href="/juz30">Soal Berikutnya</a>
