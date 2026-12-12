@extends('layouts.frontend')

@section('isi')
    <section id="reservasi ">
        <div class="container">
            <div class="row min-vh-100 justify-content-center align-items-center">
                <div class="col-7 card shadow-lg p-3 border-0 mb-5">
                    <div class="row align-items-center">
                        <div class="col-5">
                            <img src="/images/	logo-hotel.png" alt="" width="120px">
                        </div>
                        <div class="col-7">
                            <div class="card text-light border-0 text-center"
                                style="background-color: rgb(255, 136, 0) !important ">
                                <p class="m-0">Kode Reservasi :</p>
                                <h5 class="m-0" style="color: rgb(255, 238, 0) !important ">{{ $kode }}</h5>
                            </div>
                        </div>
                    </div>
                    <h1 class="mt-3 my-5 text-center fw-bold" style="color: rgba(255, 136, 0, 0.707) !important">FORM
                        RESERVASI HOTEL</h1>
                    <hr class="my-3">

                    <form action="/konfirmasi" method="POST">
                        @csrf
                        <input type="hidden" name="kamar_id" value="{{ $kamar->id }}">
                        <input type="hidden" name="total_bayar" value="{{ $total_bayar }}">
                        <input type="hidden" name="pelanggan_id" value="{{ auth()->user()->id }}">
                        <input type="hidden" name="kode" value="{{ $kode }}">
                        <div class="row mb-2 justify-content-center align-items-center">
                            <h5 class="mx-2 mb-3 fw-bold">Identitas Pemesan</h5>
                            <div class="row mb-3 justify-content-center align-items-center">
                                <label for="nama" class="col-3 col-form-label ">Nama Pemesan</label>
                                <div class="col-9">
                                    <input type="text" class="form-control bg-secondary text-light rounded-0"
                                        id="nama" value="{{ auth()->user()->nama }}" readonly>
                                </div>
                            </div>
                            <div class="row mb-3 justify-content-center align-items-center">
                                <label for="email" class="col-3 col-form-label ">Alamat Email</label>
                                <div class="col-9">
                                    <input type="email" class="form-control bg-secondary text-light rounded-0"
                                        id="email" value="{{ auth()->user()->email }}" readonly>
                                </div>
                            </div>
                            <div class="row mb-3 justify-content-center align-items-center">
                                <label for="no_hp" class="col-3 col-form-label ">Nomor Hp</label>
                                <div class="col-9">
                                    <input type="number" class="form-control bg-secondary text-light rounded-0"
                                        id="no_hp" value="{{ auth()->user()->no_hp }}" readonly>
                                </div>
                            </div>
                            <hr class="my-3">
                            <h5 class="mx-2 mb-3 fw-bold">Detail Reservasi</h5>
                            <div class="row mb-3 justify-content-center  align-items-center">
                                <label for="tipe" class="col-4 col-form-label ">Tipe Kamar</label>
                                <div class="col-8">
                                    <input type="text" class="form-control text-light rounded-0 py-3"
                                        style="background-color: rgba(255, 136, 0, 0.707) !important " id="tipe"
                                        name="tipe" value="{{ $kamar->tipe }}" readonly>
                                </div>
                            </div>
                            <div class="row mb-3 justify-content-center  align-items-center">
                                <label for="tgl_datang" class="col-4 col-form-label ">Tanggal Kedatangan</label>
                                <div class="col-8">
                                    <input type="date" class="form-control text-light rounded-0 py-3"
                                        style="background-color: rgba(255, 136, 0, 0.707) !important " id="tgl_datang"
                                        name="tgl_datang" value="{{ $tgl_datang }}" readonly>
                                </div>
                            </div>
                            <div class="row mb-3 justify-content-center  align-items-center">
                                <label for="tgl_pulang" class="col-4 col-form-label ">Tanggal Kepulangan</label>
                                <div class="col-8">
                                    <input type="date" class="form-control text-light rounded-0 py-3"
                                        style="background-color: rgba(255, 136, 0, 0.707) !important " id="tgl_pulang"
                                        name="tgl_pulang" value="{{ $tgl_pulang }}" readonly>
                                </div>
                            </div>
                            <div class="row mb-3 justify-content-center  align-items-center">
                                <label for="jml_kamar" class="col-4 col-form-label ">Jumlah Kamar</label>
                                <div class="col-8">
                                    <input type="number" class="form-control text-light rounded-0 py-3"
                                        style="background-color: rgba(255, 136, 0, 0.707) !important " id="jml_kamar"
                                        name="jml_kamar" value="{{ $jml_kamar }}" readonly>
                                </div>
                            </div>
                            <div class="row mb-3 justify-content-center  align-items-center">
                                <label for="jml_tamu" class="col-4 col-form-label ">Jumlah Tamu</label>
                                <div class="col-8">
                                    <input type="number" class="form-control text-light rounded-0 py-3"
                                        style="background-color: rgba(255, 136, 0, 0.707) !important " id="jml_tamu"
                                        name="jml_tamu" value="{{ $jml_tamu }}" readonly>
                                </div>
                            </div>
                            <div class="row mb-3 justify-content-center  align-items-center">
                                <label for="total_bayar" class="col-4 col-form-label ">Total Bayar</label>
                                <div class="col-8">
                                    <input type="text" class="form-control bg-danger text-light rounded-0 fw-bold py-3"
                                        id="total_bayar" value=" Rp. {{ number_format($total_bayar, 2, ',', '.') }}"
                                        readonly>
                                </div>
                            </div>
                            <hr class="mt-3">
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="/" class="btn btn-secondary rounded-0 px-5">
                                <i class="icon-action-undo"></i> Kembali
                            </a>
                            <button type="submit" class="btn rounded-0 px-5" style="background-color: rgb(35, 142, 27)"
                                onclick="return confirm('Anda Akan Mengkonfirmasi Pemesanan Kamar Hotel Ini')">
                                <i class="fa fa-floppy-o text-light">Konfirmasi Pesanan</i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
