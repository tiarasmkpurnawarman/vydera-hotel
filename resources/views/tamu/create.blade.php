@extends('layouts.backend')

@section('content')
    <div class="row d-flex align-items-center  justify-content-center">
        <div class="col-8">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title d-flex justify-content-center">Form Tambah Data Tamu Hotel</h3>
                    <p class="card-description d-flex justify-content-center">Isi data di bawah ini dengan lengkap !</p>
                    <form action="/tamu" class="forms-sample" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="no_identitas">Nomor Identitas</label>
                            <input type="text" class="form-control @error('no_identitas') is-invalid @enderror" name="no_identitas" id="no_identitas" placeholder="Nomor Identitas ...." value="{{ old('no_identitas') }}">
                            @error('no_identitas')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="jenis_identitas">Jenis Identitas</label>
                            <input type="text" class="form-control @error('jenis_identitas') is-invalid @enderror" name="jenis_identitas" id="jenis_identitas" placeholder="Nomor Identitas ...." value="{{ old('jenis_identitas') }}">
                            @error('jenis_identitas')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="nama_tamu">Nama Tamu</label>
                            <input type="text" class="form-control @error('nama_tamu') is-invalid @enderror" name="nama_tamu" id="nama_tamu" placeholder="Nomor Identitas ...." value="{{ old('nama_tamu') }}">
                            @error('nama_tamu')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="no_hp">Nomor Handphone</label>
                            <input type="text" class="form-control @error('no_hp') is-invalid @enderror" name="no_hp" id="no_hp" placeholder="Nomor Identitas ...." value="{{ old('no_hp') }}">
                            @error('no_hp')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="jk">Jenis Kelamin</label>
                            <select name="jk" id="jk" class="form-control p-3 @error ('jk') is-invalid @enderror">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="l" {{ old('jk') == 'l' ? "selected" : "" }}>Laki-laki</option>
                                <option value="p" {{ old('jk') == 'p' ? "selected" : "" }}>Perempuan</option>
                            </select>
                            @error('jk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="alamat">Alamat</label>
                            <input type="text" class="form-control @error('alamat') is-invalid @enderror" name="alamat" id="alamat" placeholder="Nomor Identitas ...." value="{{ old('alamat') }}">
                            @error('alamat')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success">
                                <i class="icon-wallet"></i> Simpan
                            </button>
                            <a href="/tamu" class="btn btn-danger">
                                <i class="icon-action-undo"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection