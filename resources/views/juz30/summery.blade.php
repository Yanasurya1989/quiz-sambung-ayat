<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Hasil Kuis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5" style="max-width:480px">

        <div class="card shadow rounded-4">
            <div class="card-body text-center p-4">

                <h3 class="fw-bold mb-3">Hasil Kuis 🎉</h3>

                <p>Total Soal: <strong>{{ $total }}</strong></p>
                <p>Benar: <strong class="text-success">{{ $score }}</strong></p>
                <p>Salah: <strong class="text-danger">{{ $total - $score }}</strong></p>

                <form method="POST" action="{{ route('juz30.reset') }}">
                    @csrf
                    <button class="btn btn-primary rounded-pill px-4 mt-3">
                        🔁 Mulai Kuis Lagi
                    </button>
                </form>

            </div>
        </div>
    </div>
</body>

</html>
