

<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Chi Siamo - MovieMania</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="/style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="container-fluid header">

        <div class="row align-items-center justify-content-center text-center h-100">

            <div class="col-12">

                <h1 class="text-light display-1 fw-bold">
                    CHI SIAMO
                </h1>

                <p class="text-light fs-4">
                    Scopri il mondo di MovieMania
                </p>

                <!-- BOTTONI PER CAMBIARE PAGINA -->

                <a href="{{ route('home') }}" class="btn btn-danger mt-3">
                    Home
                </a>

                <a href="{{ route('about') }}" class="btn btn-danger mt-3">
                    Chi siamo
                </a>

                <a href="{{ route('contatti') }}" class="btn btn-danger mt-3">
                    Contatti
                </a>

            </div>

        </div>

    </header>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
