@extends('template.app')

@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 mt-3">
                <h1>Kritik Dan Saran </h1>
                <div class="card mt-3">
                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Nomor Telepon</th>
                                    <th>Jenis Rawat</th>
                                    <th>Bagian</th>
                                    <th>Jenis Tanggungan</th>
                                    <th>Opsi</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @forelse ($datas as $data)
                                    <tr>
                                        <td>{{ $data->id }}</td>
                                        <td>
                                            <strong>{{ $data->nama_lengkap }}</strong>
                                        </td>
                                        <td>
                                            <strong>{{ $data->no_telepon }}</strong>
                                        </td>
                                        <td>
                                            <strong>{{ $data->jenis_rawat }}</strong>
                                        </td>
                                        <td>
                                            <strong>{{ $data->bagian->name }}</strong>
                                        </td>
                                        <td>
                                            <strong>{{ $data->jenis_tanggungan }}</strong>
                                        </td>

                                        <td>
                                            <a href="{{ route('dashboard.responden.detail', $data->id) }}" type="button"
                                                class="btn btn-primary"><i class='bx bx-search'></i></a>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">Data Kosong</td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
