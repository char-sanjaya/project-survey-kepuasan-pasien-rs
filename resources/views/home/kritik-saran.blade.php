@extends('template.main')

@section('title-front', 'Home')

@section('content-front')
    <div class="row">
        <div class="col">
            <span>
                <h1>Kritik Dan Saran</h1>
            </span>
            <form action="">
                <div class="mb-3">
                    <label for="nama-lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama-lengkap" placeholder="Nama Lengkap">
                </div>
                <div class="mb-3">
                    <label for="jenis-rawat" class="form-label">Jenis Rawat</label>
                    <select class="form-select" aria-label="Default select example" id="jenis-rawat">
                        <option selected>Pilih Jenis Rawat</option>
                        <option value="1">Rawat Inap</option>
                        <option value="2">Rawat Jalan</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="bagian" class="form-label">Bagian</label>
                    <select class="form-select" aria-label="Default select example" id="bagian">
                        @foreach ($data_bagians as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="indikator" class="form-label">Indikator</label>
                    <select class="form-select" aria-label="Default select example" id="indikator">
                        <option selected>Pilih Jenis Indikator</option>
                        <option value="1">Keramahan Petugas</option>
                        <option value="2">Kecepatan</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Saran dan Kritik</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                </div>
            </form>
        </div>

    </div>

@endsection
