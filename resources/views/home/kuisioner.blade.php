@extends('template.main')

@section('title-front', 'Home')

@section('content-front')

    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <form method="POST" action="{{ route('kuisioner.store') }}" id="submit">
            @csrf
            <div class="row">
                <div class="col text-center">
                    @if ($data_kuisioner != null)
                        <h1>Indeks: <span>{{ $data_kuisioner->indeks->jenis }}</span> </h1>
                        <p class="fw-bold">{{ $data_kuisioner->judul }}</p>
                        <input type="hidden" id="data_kuisioner" value="{{ $data_kuisioner->id }}" name="kuisioner_id">
                        <input type="hidden" id="token" value="{{ csrf_token() }}" name="token">
                        <input type="hidden" id="user_id" value="{{ $user_id }}" name="identitas_kuisioner_id">
                        <input type="hidden" value="{{ $current_index }}" name="current_index">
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
                            <input type="radio" value="{{ $jawaban->id }}" id="{{ $jawaban->name }}" name="jawaban_id">
                        </label>
                    </div>

                @empty
                    <div class="col">
                        <p class="text-center">Tidak ada data</p>
                    </div>
                @endforelse
            </div>
            <div class="mb-3 form-check">
                <label class="form-label" for="bagian">Unit / Bagian</label>
                <input type="text" class="form-control" id="bagian" name="bagian" required>
            </div>
            <button type="submit" class="btn btn-primary">Next</button>
        </form>
    </div>

    <script>
        let jawaban = document.querySelectorAll('input[name="jawaban_id"]');
        jawaban.forEach(function(e) {
            e.addEventListener('click', function() {
                jawaban.forEach(function(e) {
                    e.removeAttribute('checked');
                });
                this.setAttribute('checked', 'checked');
            });
        });








        // // let data_kuisioner = document.getElementById('data_kuisioner').value;

        // // let data_kuisioner_id = id_kuisioner.indexOf(parseInt(data_kuisioner));

        // let form = document.getElementById('submit');

        // form.addEventListener('submit', function(e) {
        //     e.preventDefault();

        //     let data_kuisioner = document.getElementById('data_kuisioner').value;
        //     let token = document.getElementById('token').value;
        //     let user_id = document.getElementById('user_id').value;
        //     let bagian = document.getElementById('bagian').value;
        //     let jawaban = document.querySelector('input[name="jawaban"]:checked').value;

        //     let data = {
        //         kuisioner_id: data_kuisioner,
        //         token: token,
        //         identitas_kuisioner_id: user_id,
        //         bagian: bagian,
        //         jawaban_id: jawaban
        //     }

        //     fetch('{{ route('kuisioner.store') }}', {
        //             method: 'POST',
        //             headers: {
        //                 'Content-Type': 'application/json',
        //                 'X-CSRF-TOKEN': token
        //             },
        //             body: JSON.stringify(data)
        //         })
        //         .then(response => response.json())
        //         .then(data => {
        //             cpnsole.log(data);

        //         })
        //         .catch((error) => {
        //             console.error('Error:', error);
        //         });




        // });
    </script>

@endsection
