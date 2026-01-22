<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hasil Jawaban</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
            padding-bottom: 60px;
            /* ⬅️ ruang untuk footer fixed */
        }

        .ayat {
            font-size: 26px;
            direction: rtl;
            text-align: right;
            line-height: 2;
        }

        .label {
            font-weight: 600;
            margin-bottom: 6px;
        }

        /* ===== FOOTER FIXED ===== */
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #f8fafc;
            border-top: 1px solid #e5e7eb;
            padding: 10px 0;
            text-align: center;
            font-size: 13px;
            color: #94a3b8;
            z-index: 999;
        }

        footer a {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 600;
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <!-- AUDIO -->
    <audio id="audioResult" src="/audio/{{ $isCorrect ? 'benar.mp3' : 'salah.mp3' }}"></audio>

    <div class="container py-5" style="max-width: 720px">

        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4">

                <!-- STATUS -->
                <h3 class="text-center mb-4">
                    {{ $isCorrect ? '✅ BENAR' : '❌ SALAH' }}
                </h3>

                <!-- SOAL -->
                <div class="mb-4">
                    <div class="label">Soal:</div>
                    <div class="ayat">
                        {{ $soal->text_ar }}
                    </div>
                </div>

                <hr>

                <!-- JAWABAN USER -->
                <div class="mb-4">
                    <div class="label">Jawaban kamu:</div>
                    <div class="ayat text-secondary">
                        {{ $jawabanUser->text_ar }}
                    </div>
                </div>

                <!-- JAWABAN BENAR -->
                <div class="mb-4">
                    <div class="label">Jawaban seharusnya:</div>
                    <div class="ayat text-success">
                        {{ $jawabanBenar->text_ar }}
                    </div>
                </div>

                <!-- SKOR -->
                <div class="text-center mb-4">
                    <span class="badge bg-primary fs-6 px-4 py-2">
                        Skor: {{ session('score') }}
                    </span>
                </div>

                <!-- NEXT -->
                <div class="text-center">
                    <a href="/juz30" class="btn btn-success btn-lg rounded-pill px-4">
                        Soal Berikutnya →
                    </a>
                </div>

            </div>
        </div>

    </div>

    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} Developed by
        <a href="https://www.instagram.com/yana_surya1989_/" target="_blank" rel="noopener">
            Yana
        </a>
    </footer>

    <!-- AUDIO SCRIPT -->
    <script>
        window.onload = () => {
            document.getElementById('audioResult').play().catch(() => {});
        };
    </script>

</body>

</html>
