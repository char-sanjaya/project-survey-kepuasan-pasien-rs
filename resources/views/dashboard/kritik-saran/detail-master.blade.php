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


                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <form id="form-proses" method="POST"
                                    action="{{ route('dashboard.kritik-saran.store', $kritikSaran->id) }}">
                                    <input type="hidden" name="status_laporan" value="Proses">
                                    <input type="hidden" name="id" value="{{ $kritikSaran->id }}">
                                    @csrf
                                    <button class="btn btn-success me-md-2" type="submit" id="proses"
                                        {{ $kritikSaran->status_laporan == 'Selesai' || $kritikSaran->status_laporan == 'Proses' ? 'disabled' : '' }}>
                                        @if ($kritikSaran->status_laporan == 'Proses')
                                            <i class="fas fa-check"></i> Sedang Diproses
                                        @elseif ($kritikSaran->status_laporan == 'Selesai')
                                            <i class="fas fa-check"></i> Selesai
                                        @else
                                            <i class="fas fa-check"></i> Proses
                                        @endif
                                    </button>
                                </form>

                                <form id="form-selesai" method="POST"
                                    action="{{ route('dashboard.kritik-saran.store', $kritikSaran->id) }}">
                                    <input type="hidden" name="status_laporan" value="Selesai">
                                    <input type="hidden" name="id" value="{{ $kritikSaran->id }}">
                                    @csrf
                                    <button class="btn btn-danger me-md-2" type="submit" id="selesai"
                                        {{ $kritikSaran->status_laporan == 'Selesai' ? 'disabled' : '' }}>
                                        @if ($kritikSaran->status_laporan == 'Selesai')
                                            <i class="fas fa-check"></i> Sudah Selesai
                                        @else
                                            <i class="fas fa-check"></i> Selesai
                                        @endif
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

    <script>
        let proses = document.getElementById('proses');
        let selesai = document.getElementById('selesai');

        let formProses = document.getElementById('form-proses');

        proses.addEventListener('click', function(e) {
            e.preventDefault();
            formProses.submit();
        });
    </script>
@endsection
