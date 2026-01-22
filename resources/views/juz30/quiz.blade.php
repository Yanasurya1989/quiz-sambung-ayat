<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kuis Tahfidz Juz 30</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
        }

        .ayat {
            font-size: 30px;
            direction: rtl;
            text-align: right;
            line-height: 2;
        }

        .option-btn {
            font-size: 22px;
            direction: rtl;
            text-align: right;
            white-space: normal;
        }

        /* .tajweed {
            cursor: pointer;
            padding: 0 2px;
        } */

        .tajweed:hover {
            background: rgba(255, 193, 7, 0.25);
            border-radius: 4px;
        }

        .tajweed {
            cursor: pointer;
            padding: 2px 4px;
            border-radius: 6px;
            transition: 0.2s;
        }

        /* Contoh rule */
        .tajweed.ikhfa {
            background: rgba(255, 193, 7, 0.25);
        }

        .tajweed.idgham {
            background: rgba(13, 110, 253, 0.25);
        }

        .tajweed.iqlab {
            background: rgba(220, 53, 69, 0.25);
        }

        .tajweed.izhar {
            background: rgba(25, 135, 84, 0.25);
        }

        .tajweed:hover {
            box-shadow: inset 0 0 0 2px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>

<body>

    @php
        $surah = str_pad($soal->surah_number, 3, '0', STR_PAD_LEFT);
        $ayat = str_pad($soal->ayat_number, 3, '0', STR_PAD_LEFT);
    @endphp

    <!-- AUDIO UTAMA -->
    <audio id="audioIntro" src="/audio/pembuka.mp3" preload="auto"></audio>
    <audio id="audioAyat" src="/audio/{{ $surah }}/{{ $ayat }}.mp3" preload="auto"></audio>

    <div class="container py-5" style="max-width: 720px">

        <!-- PROGRESS -->
        {{-- @php
            $progress = (session('current') / session('total')) * 100;
        @endphp --}}

        {{-- @php
            $progress = ((session('current') + 1) / 10) * 100;
        @endphp --}}

        @php
            $progress = ((session('current') + 1) / 10) * 100;
        @endphp

        <div class="mb-4">
            {{-- <div class="progress" style="height: 14px">
                <div class="progress-bar progress-bar-striped progress-bar-animated"
                    style="width: {{ $progress }}%">
                </div>
            </div> --}}

            <div class="progress" style="height:14px">
                <div class="progress-bar progress-bar-striped progress-bar-animated"
                    style="width: {{ $progress }}%">
                </div>
            </div>

            <small class="text-muted">
                Soal {{ session('current') + 1 }} / 10 • Skor: {{ session('score') }}
            </small>
            {{-- <small class="text-muted"> --}}
            {{-- Soal {{ session('current') + 1 }} / {{ session('total') }}
                • Skor: {{ session('score') }} --}}

            {{-- Soal {{ session('current') + 1 }} / 10
                • Skor: {{ session('score') }}

            </small> --}}
        </div>

        <!-- CARD -->
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4">

                <h4 class="text-center mb-4 fw-bold">Lanjut Ayat</h4>

                <!-- AYAT + TAJWID -->
                <div class="ayat mb-4">
                    {!! renderAyatWithTajweed($soal->text_ar, $tajweedData["verse_{$soal->ayat_number}"] ?? [], $surah, $ayat) !!}
                </div>

                <!-- OPTIONS -->
                <form method="POST" action="/juz30/check">
                    @csrf
                    <input type="hidden" name="correct_id" value="{{ $jawabanBenar->id }}">

                    <div class="d-grid gap-3">
                        @foreach ($options as $opt)
                            <button type="submit" name="answer_id" value="{{ $opt->id }}"
                                class="btn btn-outline-primary option-btn rounded-3 p-3">
                                {{ $opt->text_ar }}
                            </button>
                        @endforeach
                    </div>
                </form>

            </div>
        </div>

    </div>

    <!-- SCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            const intro = document.getElementById('audioIntro');
            const ayat = document.getElementById('audioAyat');

            // AUDIO PEMBUKA → AYAT
            intro.play().then(() => {
                intro.onended = () => ayat.play();
            }).catch(() => {
                // autoplay blocked → user interaction required
            });

            // KLIK TAJWID → AUDIO TAJWID
            document.querySelectorAll('.tajweed').forEach(el => {
                el.addEventListener('click', e => {
                    e.stopPropagation();

                    const src = el.dataset.audio;
                    if (!src) return;

                    const audio = new Audio(src);
                    audio.play();
                });
            });

        });
    </script>

</body>

</html>
