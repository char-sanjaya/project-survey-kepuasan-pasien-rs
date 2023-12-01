@extends('template.main')

@section('title-front', 'Home')

@section('content-front')
    <div class="row">
        <div class="col">
            <h1 class="mt-5 tentang">
                Aplikasi Indeks
                Kepuasan Pasien
                RS Qadr
            </h1>
            <p class="fw-bold">
                Indeks kepuasan pasien tentang pelayanan
                kesehatan RS Qadr
            </p>
        </div>
        <div class="col">
            <img class="img-fluid" src="{{ asset('assets/img/home-image.png') }}" alt=""">
        </div>
    </div>
    <div class="row mt-5 bg-custom">
        <div class="col">
            <h1 class="text-center text-light mt-5 mb-5">
                “Bantu kami untuk selalu meningkatkan pelayanan
                kesehatan dengan memberikan penilaian secara online”
            </h1>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col">
            <img class="img-fluid" src="{{ asset('assets/img/home-image.png') }}" alt=""">
        </div>
        <div class="col">
            <div class="row mt-5 text-center">
                <div class="col-6">
                    <p class="fs-3"><i class="bi emot bi-emoji-heart-eyes"></i></p>
                    <p class="mt-3 fs-6 fw-bold">Sangat Memuaskan</p>
                </div>
                <div class="col-6">
                    <p class="fs-3"><i class="bi emot bi-emoji-smile"></i></p>
                    <p class="mt-3 fs-6 fw-bold">Memuaskan</p>
                </div>
                <div class="col-6 mt-5">
                    <p class="fs-3"><i class="bi emot bi-emoji-neutral"></i></p>
                    <p class="mt-3 fs-6 fw-bold">Cukup Memuaskan</p>
                </div>
                <div class="col-6 mt-5">
                    <p class="fs-3"><i class="bi emot bi-emoji-frown"></i></p>
                    <p class="mt-3 fs-6 fw-bold">Kurang Memuaskan</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <h1 class="mt-5 tentang">
                Diagram
                Jawaban dari
                Reponden
            </h1>
            <p class="fw-bold">
                Hasil ini diambil dari jawaban dari para
                responden yang telah dikirimkan melalui
                pengisian kuesioner
            </p>
        </div>
        <div class="col">
            <img class="img-fluid" src="{{ asset('assets/img/charts.png') }}" alt=""">
        </div>
    </div>

    <div class="row background-image-home">
        <div class="col ">

        </div>
    </div>
@endsection
