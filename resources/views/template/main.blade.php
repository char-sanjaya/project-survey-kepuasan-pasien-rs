<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta content="{{ csrf_token() }}" name="csrf-token">
    <title>@yield('title-front')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Jomhuria&display=swap');

        .tentang {
            font-family: 'Jomhuria', cursive;
            font-size: 80px;

        }

        .background-image-home {
            background-image: url('../assets/img/background-home.png');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }

        .emot {
            color: #9e33cf;
        }

        .bg-custom {
            background-color: #0d6efd;
            /* For browsers that do not support gradients */
            background-image: linear-gradient(#0d6efd, #81a8e2);
        }

        @media (max-width: 768px) {
            .tentang {
                font-size: 40px !important;
            }
        }

        @media (max-width: 576px) {
            .tentang {
                font-size: 50px !important;
            }
        }

        input[type=radio] {
            display: none;
        }

        .selectable:has(input:checked) {
            border: 2px solid green;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">Indeks Kepuasan Pasien RS Qadr</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav text-center ms-auto">
                    <li class="nav-item p-3 ">
                        <a class="nav-link active" aria-current="page" href="#">Indeks</a>
                    </li>
                    <li class="nav-item p-3">
                        <a class="nav-link" href="#">Hasil</a>
                    </li>
                    <li class="nav-item p-3">
                        <a class="nav-link" href="{{ route('identitas-kuisioner') }}">Beri Penilaian</a>
                    </li>
                    <li class="nav-item p-3">
                        <a class="nav-link" href="{{ route('kritik-saran') }}"><button type="button"
                                class="btn btn-primary"><i class="bi bi-chat-text"></i> Kritik &
                                Saran</button>
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
    <div class="container">
        @yield('content-front')
    </div>
    <footer class="py-3 bg-dark my-4">

        <p class="text-center text-white ">© Aplikasi kepuasan pasien RS Qadr. All Right Reserved</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>

</body>

</html>
