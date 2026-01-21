<h2>Lanjut Ayat</h2>

<div style="font-size:28px; direction:rtl;">
    {{ $question->text_ar }}
</div>

<form method="POST" action="/juz30/check">
    @csrf
    <input type="hidden" name="question_id" value="{{ $question->id }}">

    @foreach($options as $opt)
        <button name="answer_id" value="{{ $opt->id }}">
            {{ $opt->text_ar }}
        </button><br><br>
    @endforeach
</form>

<p>Soal {{ session('current') + 1 }} / {{ session('total') }}</p>
