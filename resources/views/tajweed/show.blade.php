@extends('layouts.app')

@section('content')
    <div class="container">

        @foreach ($ayat as $i => $row)
            <div class="ayat mb-4">
                {!! renderAyatWithTajweed($row->text_ar, $tajwid['verse']['verse_' . $i] ?? []) !!}
            </div>
        @endforeach

    </div>
@endsection
