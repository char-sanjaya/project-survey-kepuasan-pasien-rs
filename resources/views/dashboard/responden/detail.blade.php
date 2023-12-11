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
                                    <th>Kuisioner</th>
                                    <th>Jawaban</th>
                                    <th>Bagian</th>
                                    <th>Skor</th>
                                    <th>Created At</th>

                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @forelse ($respondens as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}
                                        </td>
                                        <td>
                                            <strong>{{ $data->kuisioner->judul }}</strong>
                                        </td>
                                        <td>
                                            <strong>{{ $data->jawaban->name }}</strong>
                                        </td>
                                        <td>
                                            <strong>{{ $data->bagian }}</strong>
                                        </td>
                                        <td>
                                            <strong>{{ $data->skor }}</strong>
                                        </td>
                                        <td>
                                            <strong>{{ $data->created_at }}</strong>
                                        </td>



                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">Data Kosong</td>
                                    </tr>
                                @endforelse
                                <tr>
                                    <td colspan="3" class="text-center"><strong>Total Skor</strong></td>
                                    <td colspan="3" class="text-center"><strong>{{ $total }}</strong></td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
