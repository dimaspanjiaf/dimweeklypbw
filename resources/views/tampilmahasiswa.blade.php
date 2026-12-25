@extends('layouts.backend')

@section('content')
 <div class="text-center mt-4">
    <h1>Edit Mahasiswa</h1>
</div>
<div class="row justify-content-center">
    <div class="col-6">
        <div class="card">
            <div class="card-body">
                <form action="/editmahasiswa/{{$data->id}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="nama">Nama:</label>
                        <input type="text" class="form-control" id="nama" name="nama" required value="{{ $data->nama }}">
                    </div>

                    <div class="mb-3">
                        <label for="nim">NIM:</label>
                        <input type="text" class="form-control" id="nim" name="nim" required value="{{ $data->nim }}"  >
                    </div>

                    <div class="mb-3">
                        <label for="prodi">Program Studi:</label>
                        <input type="text" class="form-control" id="prodi" name="prodi" required value="{{ $data->prodi }}">
                    </div>

                    <div class="mb-3">
                        <label for="email">Email:</label>
                        <input type="email" class="form-control" id="email" name="email" required value="{{ $data->email }}">
                    </div>

                    <div class="mb-3">
                        <label for="nohp">No HP:</label>
                        <input type="text" class="form-control" id="nohp" name="nohp" required value="{{ $data->nohp }}">
                    </div>

                    <div class="mb-3">
                          <label for="foto" class="form-label">
                                    Foto
                                </label>
                                <input
                                    type="file"
                                    class="form-control"
                                    id="foto"
                                    name="foto"
                                    accept="image/*" value="{{ $data->foto }}"
                                >
                    </div>  

                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>

                <div class="text-center mt-3">
                    <a href="/datamahasiswa" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection