@extends('template.main')

@section('title-front', 'Home')

@section('content-front')
    <div class="row">
        <div class="col">
            <span>
                <h1>Identitas Pasien</h1>
            </span>
            <form method="POST" action="{{ route('identitas-kuisioner.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="nama-lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama_lengkap" id="nama-lengkap" placeholder="Nama Lengkap"
                        required autofocus>
                </div>
                <div class="mb-3">
                    <label for="nomor-telepon" class="form-label">Nomor Telepon</label>
                    <input type="number" min="0" class="form-control" name="nomor_telepon" id="nomor-telepon"
                        placeholder="Nama Lengkap" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="jenis-rawat" class="form-label">Jenis Rawat</label>
                    <select class="form-select" name="jenis_rawat" required aria-label="Default select example"
                        id="jenis-rawat">

                        <option value="Rawat-Inap">Rawat Inap</option>
                        <option value="Rawat-Jalan">Rawat Jalan</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="bagian" class="form-label">Bagian</label>
                    <select class="form-select" name="bagian" required aria-label="Default select example" id="bagian">

                    </select>
                </div>
                <div class="mb-3">
                    <label for="indikator" class="form-label">Jenis Tanggungan</label>
                    <select class="form-select" name="jenis_tanggungan" required aria-label="Default select example"
                        id="jenis-tanggungan">
                        <option value="BPJS">BPJS</option>
                        <option value="Pribadi">Pribadi</option>
                        <option value="Asuransi">Asuransi</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Kirim</button>
            </form>
        </div>

    </div>

    <script>
        const firstSelect = document.getElementById('jenis-rawat');
        const secondSelect = document.getElementById('bagian');

        firstSelect.addEventListener('change', updateSecondSelectOptions);

        function updateSecondSelectOptions() {
            const selectedOption = firstSelect.selectedOptions[0].value;
            const secondSelectOptions = secondSelect.options;

            secondSelectOptions.length = 0;

            if (selectedOption === 'Rawat-Inap') {
                fetch('{{ route('api.rawatInap-bagian') }}')
                    .then(response => response.json())
                    .then(data => {
                        // data is array

                        if (Array.isArray(data)) {
                            data.forEach(bagian => {
                                const option = document.createElement('option');
                                option.value = bagian.id;
                                option.textContent = bagian.name;
                                secondSelect.appendChild(option);
                            });
                        } // data is object
                        else if (typeof data === 'object') {
                            data.data.forEach(bagian => {
                                const option = document.createElement('option');
                                option.value = bagian.id;
                                option.textContent = bagian.name;
                                secondSelect.appendChild(option);
                            });
                        } else {
                            // Handle the case when data is not an array or object
                            console.error('Data is not an array or object');
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching data:', error);
                    });
            } else if (selectedOption === 'Rawat-Jalan') {
                fetch('{{ route('api.rawatJalan-bagian') }}')
                    .then(response => response.json())
                    .then(data => {
                        if (Array.isArray(data)) {
                            data.forEach(bagian => {
                                const option = document.createElement('option');
                                option.value = bagian.id;
                                option.textContent = bagian.nama;
                                secondSelect.appendChild(option);
                            });
                        } // data is object
                        else if (typeof data === 'object') {
                            data.data.forEach(bagian => {
                                const option = document.createElement('option');
                                option.value = bagian.id;
                                option.textContent = bagian.name;
                                secondSelect.appendChild(option);
                            });
                        } else {
                            // Handle the case when data is not an array or object
                            console.error('Data is not an array or object');
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching data:', error);
                    });
            }
        }
    </script>

@endsection
