@extends('layouts.frontend')

@section('isi')
    <section id="profil" class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold">PROFIL SAYA</h2>
            <p class="text-center text-muted mb-5">
                Kelola informasi pribadi akun Vydera Hotel Anda.
            </p>
            <div class="row justify-content-center">
                <div class="col-lg-7 col-md-9">
                    <div class="card border-0 shadow-sm p-4">
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <i class="fas fa-user-circle icon-profil"></i>
                                <h4 class="mt-3">{{ $pelanggan->nama }}</h4>
                                <p class="text-muted">Pelanggan Vydera Hotel</p>
                            </div>
                            <hr>
                            @if(session('info'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('info') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif
                            <form action="/profil" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="nama" class="form-label fw-bold">Nama Lengkap</label>
                                    <input type="text" class="form-control rounded-0 py-3 @error('nama') is-invalid @enderror"
                                        name="nama" id="nama" value="{{ old('nama') ?? $pelanggan->nama }}">
                                    @error('nama')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label fw-bold">Email</label>
                                    <input type="email" class="form-control rounded-0 py-3 @error('email') is-invalid @enderror"
                                        name="email" id="email" value="{{ old('email') ?? $pelanggan->email }}">
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="no_hp" class="form-label fw-bold">Nomor HP</label>
                                    <input type="text" class="form-control rounded-0 py-3 @error('no_hp') is-invalid @enderror"
                                        name="no_hp" id="no_hp" value="{{ old('no_hp') ?? $pelanggan->no_hp }}">
                                    @error('no_hp')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="d-flex justify-content-between flex-wrap gap-2">
                                    <a href="/" class="btn btn-dark rounded-0 px-4 py-2">
                                        Kembali
                                    </a>
                                    <button type="submit" class="btn btn-profil rounded-0 px-4 py-2">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection