@extends('template.main')

@section('title-front', 'Home')

@section('content-front')

    <div class="container-fluid">
        <div class="row">
            <div class="col text-center">
                <h1>Indeks: </h1>
                <p></p>
            </div>
        </div>

        <div class="row text-center">
            <div class="col-6">
                <label for="memuaskan" class="selectable">
                    <div class="text-center p-3">
                        <p class="fs-3"><i class="bi emot bi-emoji-heart-eyes"></i></p>
                        <p class="mt-3 fs-6 fw-bold">Sangat Memuaskan</p>
                    </div>
                    <input type="radio" id="memuaskan" name="sangat-memuaskan">
                </label>

            </div>
            <div class="col-6">
                <label for="kurang memuaskan" class="selectable">
                    <div class="text-center p-3">
                        <p class="fs-3"><i class="bi emot bi-emoji-heart-eyes"></i></p>
                        <p class="mt-3 fs-6 fw-bold">Sangat Memuaskan</p>
                    </div>
                    <input type="radio" id="kurang memuaskan" name="sangat-memuaskan">
                </label>

            </div>
            <div class="col-6">
                <label for="cukup memuaskan" class="selectable">
                    <div class="text-center p-3">
                        <p class="fs-3"><i class="bi emot bi-emoji-heart-eyes"></i></p>
                        <p class="mt-3 fs-6 fw-bold">Sangat Memuaskan</p>
                    </div>
                    <input type="radio" id="cukup memuaskan" name="sangat-memuaskan">
                </label>

            </div>
            <div class="col-6">
                <label for="tidak memuaskan" class="selectable">
                    <div class="text-center p-3">
                        <p class="fs-3"><i class="bi emot bi-emoji-heart-eyes"></i></p>
                        <p class="mt-3 fs-6 fw-bold">Sangat Memuaskan</p>
                    </div>
                    <input type="radio" id="tidak memuaskan" name="sangat-memuaskan">
                </label>

            </div>
        </div>
    </div>
@endsection
