@extends('layouts.backend')

@section('content')
    <div class="row d-flex justify-content-center">
        <div class="col-8">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title d-flex justify-content-center">Form Edit Tamu Hotel Vydera</h3>
                    <p class="card-description d-flex justify-content-center">Isi data di bawah ini dengan lengkap!</p>

                    <form action="/tamu" class="forms-sample" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_method" value="PUT">
                        <input type="hidden" name="id" value="{{ $tamu->id }}">
                        <input type="hidden" name="photoLama" value="{{ $tamu->photo }}">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="no_identitas">No Identitas Tamu</label>
                            <input type="string" class="form-control @error ('no_identitas') is-invalid @enderror"  name="no_identitas" id="name" placeholder="No Identitas......." value="{{ old('no_identitas') ?? $tamu->no_identitas }}">
                            @error('no_identitas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="jenis_identitas">Jenis Identitas Tamu</label>
                            <input type="string" class="form-control @error ('jenis_identitas') is-invalid @enderror"  name="jenis_identitas" id="name" placeholder="Jenis Identitas ......." value="{{ old('jenis_identitas') ?? $tamu->jenis_identitas }}">
                            @error('jenis_identitas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="nama_tamu">Nama Tamu Hotel</label>
                            <input type="string" class="form-control @error ('nama_tamu') is-invalid @enderror"  name="nama_tamu" id="name" placeholder="Nama Tamu ......." value="{{ old('nama_tamu') ?? $tamu->nama_tamu }}">
                            @error('nama_tamu')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="no_hp">Nomor Hp Tamu Hotel</label>
                            <input type="string" class="form-control @error ('no_hp') is-invalid @enderror"  name="no_hp" id="name" placeholder="Nomor Tamu ......." value="{{ old('no_hp') ?? $tamu->no_hp }}">
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="jk">Jenis Kelamin</label>
                           <select name="jk" id="jk" class="form-control">
                                <option value="l" {{ (old('jk') == 'l' || $tamu->jk == 'l') ? "selected" : "" }}>l</option>
                                <option value="p" {{ (old('jk') == 'p' || $tamu->jk == 'p') ? "selected" : "" }}>p</option>
                           </select>
                            @error('jk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="alamat">Alamat Tamu Hotel</label>
                            <input type="text" class="form-control @error ('alamat') is-invalid @enderror"  name="alamat" id="name" placeholder="Alamat Tamu ......." value="{{ old('alamat') ?? $tamu->alamat }}">
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-floppy-o"></i> Simpan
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