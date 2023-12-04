@extends('template.app')

@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 mt-3">
                <h1>Detail Laporan</h1>
                <div class="card mt-3">
                    <div class="row p-4">
                        <div class="col-6">
                            <h6>Nama Lengkap:</h6>
                            <h6>Jenis Rawat:</h6>
                            <h6>Bagian:</h6>
                            <h6>Indikator:</h6>
                            <h6>Kritik/Saran:</h6>
                        </div>
                        <div class="col-6">
                            <h6>{{ $kritikSaran->name }}</h6>
                            <h6>{{ $kritikSaran->jenis_rawat }}</h6>
                            <h6>{{ $kritikSaran->bagian->name }}</h6>
                            <h6>{{ $kritikSaran->indek->jenis }}</h6>
                            <h6>{{ $kritikSaran->saran_kritik }}</h6>

                            <button class="btn btn-success" id="proses">
                                Proses
                            </button>
                            <button class="btn btn-danger" id="selesai">
                                Selesai
                            </button>

                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

    <script>
        let proses = document.getElementById('proses');
        let selesai = document.getElementById('selesai');

        // jika tombol proses di klik maka akan mengubah status menjadi proses dan mengubah warna tombol menjadi disabled
        proses.addEventListener('click', function() {
            proses.classList.add('disabled');
            proses.innerHTML = 'Sedang diProses...';
            proses.style.backgroundColor = '#28a745';
            proses.style.borderColor = '#28a745';
            proses.style.color = '#fff';
            proses.style.cursor = 'not-allowed';
            proses.style.pointerEvents = 'none';
            selesai.classList.remove('disabled');
            selesai.style.backgroundColor = '#dc3545';
            selesai.style.borderColor = '#dc3545';
            selesai.style.color = '#fff';
            selesai.style.cursor = 'pointer';
            selesai.style.pointerEvents = 'auto';

            // mengirim data ke controller
            $.ajax({
                url: "{{ route('dashboard.kritik-saran.store', $kritikSaran->id) }}",
                type: "POST",
                data: {
                    _method: 'PUT',
                    _token: '{{ csrf_token() }}',
                    status_laporan: 'Diproses'
                },
                success: function(data) {
                    console.log(data);
                }
            });
        });
    </script>
@endsection
