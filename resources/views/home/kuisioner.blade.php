@extends('template.main')

@section('title-front', 'Home')

@section('content-front')

    <div class="container-fluid">
        <div class="row">
            <div class="col text-center">
                @if ($data_kuisioner != null)
                    <h1>Indeks: <span>{{ $data_kuisioner->indeks->jenis }}</span> </h1>
                    <p class="fw-bold">{{ $data_kuisioner->judul }}</p>
                    <input type="hidden" id="data_kuisioner" value="{{ $data_kuisioner->id }}" name="data_kuisioner">
                    <input type="hidden" id="token" value="{{ csrf_token() }}" name="token">
                    <input type="hidden" id="user_id" value="{{ $user_id }}" name="user_id">
                @else
                    <h1>Indeks: <span>Belum ada</span> </h1>
                    <p>Belum ada kuisioner</p>
                @endif
            </div>
        </div>

        <div class="row text-center">
            @forelse ($jawabans as $jawaban)
                <div class="col-6">
                    <label for="{{ $jawaban->name }}" class="selectable">
                        <div class="text-center p-3">
                            <p class="fs-3"><i class="bi emot {{ $jawaban->icon }}"></i></p>
                            <p class="mt-3 fs-6 fw-bold">{{ $jawaban->name }}</p>
                        </div>
                        <input type="radio" value="{{ $jawaban->id }}" id="{{ $jawaban->name }}" name="jawaban">
                    </label>
                </div>

            @empty
                <div class="col">
                    <p class="text-center">Tidak ada data</p>
                </div>
            @endforelse

        </div>
    </div>

    <script>
        let jawaban = document.getElementsByName('jawaban');
        let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        let urlKuisionerApiId = "{{ route('kuisioner.api') }}";
        let user_id = document.getElementById('user_id').value;

        let id_kuisioner = [];

        fetch("http://127.0.0.1:8000/api/kuisioner-api")
            .then(response => response.json())
            .then(data => {
                data.data.forEach(element => {
                    id_kuisioner.push(element.id);
                });

                // let id_kuisionerIncrement = id_kuisioner.indexOf(parseInt(document.getElementById('data_kuisioner')
                //     .value) + 1);

                let id_kuisionerIncrement = document.getElementById('data_kuisioner').value;



                jawaban.forEach(element => {
                    element.addEventListener('click', function() {
                        let jawaban = element.value;
                        let id_kuisioner_length = id_kuisioner.length;


                        if (id_kuisionerIncrement == id_kuisioner_length) {
                            fetch("http://127.0.0.1:8000/kuisioner", {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json, text-plain, */*',
                                        'X-Requested-With': 'XMLHttpRequest',
                                        'X-CSRF-TOKEN': token
                                    },
                                    body: JSON.stringify({
                                        is_last: true,
                                        next_id: id_kuisioner[id_kuisionerIncrement],
                                        kuisioner_id: id_kuisionerIncrement,
                                        jawaban_id: jawaban,
                                        identitas_kuisioner_id: user_id
                                    })
                                }).then((data) => {
                                    window.location.href = "{{ route('kuisioner.success') }}"
                                })
                                .catch(function(error) {
                                    console.log(error);
                                });
                        } else {
                            fetch('http://127.0.0.1:8000/kuisioner', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json, text-plain, */*',
                                        'X-Requested-With': 'XMLHttpRequest',
                                        'X-CSRF-TOKEN': token
                                    },
                                    body: JSON.stringify({
                                        next_id: id_kuisioner[id_kuisionerIncrement],
                                        kuisioner_id: id_kuisionerIncrement,
                                        jawaban_id: jawaban,
                                        identitas_kuisioner_id: user_id
                                    })
                                }).then((data) => {

                                    id_kuisionerIncrement++;

                                    window.location.href =
                                        `http://127.0.0.1:8000/kuisioner/${ 
                                            id_kuisioner[id_kuisionerIncrement - 1]
                                        }/${user_id}`

                                })

                                .catch(function(error) {
                                    console.log(error);
                                });
                        }
                    });
                });
            });

        // let data_kuisioner = document.getElementById('data_kuisioner').value;

        // let data_kuisioner_id = id_kuisioner.indexOf(parseInt(data_kuisioner));
    </script>

@endsection
