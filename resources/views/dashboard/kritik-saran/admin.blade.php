@extends('template.app')

@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 mt-3">
                <h1> Laporan {{ Auth::user()->name }} </h1>
                <div class="card mt-3">
                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Pesan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @forelse ($datas as $data)
                                    <tr>
                                        <td>{{ $data->id }}</td>
                                        <td>
                                            <strong>{{ $data->name }}</strong>
                                        </td>
                                        <td>
                                            <strong>{{ $data->saran_kritik }}</strong>
                                        </td>

                                        <td>

                                            @if ($data->status_laporan == 'Proses')
                                                <strong>
                                                    Proses
                                                </strong>
                                            @elseif ($data->status_laporan == 'Selesai')
                                                <strong>
                                                    Selesai
                                                </strong>
                                            @else
                                                <strong>
                                                    Belum Diproses
                                                </strong>
                                            @endif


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
