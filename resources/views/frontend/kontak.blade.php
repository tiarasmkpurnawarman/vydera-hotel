@extends('layouts.frontend')

@section('isi')
<section id="hero">
    <div class="container d-flex align-items-center text-light justify-content-center">
        <div class="row w-100 d-flex justify-content-center align-items-center">
            <div class="col-8">
                <div class="title text-center">
                    <h3 class="fs-1">HUBUNGI KAMI</h3>
                    <h1 class="text-center fw-normal">Vydera Hotel</h1>
                    <p class="lead text-light text-center">Kami siap membantu setiap kebutuhan Anda.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="kontak">
    <div class="container">
        <h1 class="my-5 text-center">KONTAK KAMI</h1>
        <div class="row justify-content-center mb-5">
            <div class="col-lg-6 col-md-8 col-11 card shadow-lg p-5">
                <p class="lead">Silakan hubungi kami untuk informasi dan pertanyaan lebih lanjut.</p>
                <hr class="mb-4">
                @if(session('info'))
                    <div class="alert alert-success" role="alert">
                        {{ session('info') }}
                        <a href="/pesansaya" class="alert-link">Lihat Pesan</a>
                    </div>
                @endif
                @auth('web')
                    <form action="/kontak" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" class="form-control py-3"
                                value="{{ auth('web')->user()->nama }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control py-3"
                                value="{{ auth('web')->user()->email }}" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="pesan" class="form-label fw-bold">
                                Pesan <span class="text-danger">*</span>
                            </label>
                            <textarea name="pesan" id="pesan" rows="5"
                                class="form-control py-3 @error('pesan') is-invalid @enderror"
                                placeholder="Tuliskan pesan Anda"
                                maxlength="2000" required>{{ old('pesan') }}</textarea>
                            @error('pesan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn text-white rounded-0 btn-lg w-100 mt-3"
                            style="background-color: #e6820f;">
                            Kirim Pesan
                        </button>
                        <div class="text-center mt-4">
                            <a href="/pesansaya" class="text-decoration-none text-dark">
                                <i class="fas fa-envelope me-1"></i> Lihat Pesan Saya
                            </a>
                        </div>
                    </form>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-envelope fs-1 mb-4" style="color: #e6820f;"></i>
                        <h5>Hubungi Vydera Hotel</h5>
                        <p class="text-muted">
                            Silakan login terlebih dahulu untuk mengirim pesan
                            dan menerima balasan dari pihak hotel.
                        </p>
                        <a href="/loginuser" class="btn text-white rounded-0 px-5 py-3 mt-3"
                            style="background-color: #e6820f;">
                            Login Sekarang
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</section>
@endsection