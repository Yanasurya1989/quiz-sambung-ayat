<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Rekap Hasil Quiz</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f5f9;
            padding-bottom: 60px;
            /* ⬅️ ruang footer fixed */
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
            margin-left: 4px;
            /* ⬅️ PENTING: cegah byYana */
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container py-5" style="max-width:600px">

        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5 text-center">

                <h3 class="fw-bold mb-4">📊 Rekap Quiz Juz 30</h3>

                <p class="fs-5 mb-2">Total Soal: <b>{{ $total }}</b></p>
                <p class="fs-5 mb-3">Jawaban Benar: <b>{{ $score }}</b></p>

                <h2 class="mb-4">
                    Nilai:
                    <span class="badge bg-success">
                        {{ round(($score / $total) * 100) }}%
                    </span>
                </h2>

                <a href="/juz30/restart" class="btn btn-primary btn-lg rounded-pill px-5">
                    🔄 Mulai Quiz Lagi
                </a>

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

</body>

</html>
