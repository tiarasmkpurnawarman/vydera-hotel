@extends('layouts.frontend')

@section('isi')
    <section id="bayar_reservasi">
        <div class="container">
            <div class="row min-vh-100 justify-content-center align-items-center">
                <div class="col-12 card shadow-lg p-3 border-0 mb-5">
                    <div class="row justify-content-center align-items-center">
                        <div class="col-2 justify-content-center">
                            <img src="/images/	logo-hotel.png" alt="" width="120px">
                        </div>
                    </div>
                    <h1 class="mt-3 text-center fw-bold" style="color: rgba(255, 136, 0, 0.707) !important">KONFIRMASI
                        PEMBAYARAN RESERVASI</h1>
                    <hr class="my-3">
                    <h5 class="mx-2 mb-3 fw-bold">Identitas Reservasi</h5>
                    <table class="table table-hover table-striped">
                        <tr>
                            <td>Kode Reservasi</td>
                            <td>{{ $reservasi->kode }}</td>
                        </tr>
                        <tr>
                            <td>Nama Pemesan</td>
                            <td>{{ auth()->user()->nama }}</td>
                        </tr>
                        <tr>
                            <td>Tanggal Check-in</td>
                            <td>{{ \Carbon\Carbon::parse($reservasi->tgl_datang)->isoFormat('DD MMMM YYYY') }}</td>
                        </tr>
                        <tr>
                            <td>Tanggal Check-out</td>
                            <td>{{ \Carbon\Carbon::parse($reservasi->tgl_pulang)->isoFormat('DD MMMM YYYY') }}</td>
                        </tr>
                        <tr>
                            <td width="400">Tipe Kamar</td>
                            <td>{{ $reservasi->kamar->tipe }}</td>
                        </tr>
                        <tr>
                            <td>Jumlah Kamar</td>
                            <td>{{ $reservasi->jml_kamar }}</td>
                        </tr>
                        <tr>
                            <td>Jumlah Tamu</td>
                            <td>{{ $reservasi->jml_tamu }}</td>
                        </tr>
                    </table>
                    <hr class="my-3">
                    <h5 class="mx-2 mb-1 fw-bold">Tata Cara Pembayaran</h5>
                    <p class="mx-2">Lakukan Transfer ke BRI dengan ketentuan sebagai berikut :</p>
                    <ul>
                        <li>Nomor Rekening : <span class="text-danger fw-bold">2442067854</span></li>
                        <li>Tambahkan Keterangan Pada Transaksi : "Pembayaran reservasi untuk nomor reservasi <span
                                class="fw-bold">{{ $reservasi->kode }}</span>"</li>
                        <li>Jumlah yang harus dibayar : <span class="text-danger fw-bold">Rp.
                                {{ number_format($reservasi->total_bayar, 2, ',', '.') }}</span></li>
                    </ul>
                    <div class="row align-items-center">
                        <div class="col-4">
                            <img src="/images/nofile.png" alt="" class="w-100" id="img-preview"
                                style="width: 100%; height: 300px; object-fit: contain;">
                        </div>
                        <div class="col-8">
                            <form action="/konfirmasibayar" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="id" value="{{ $reservasi->id }}">
                                <div class="mb-3">
                                    <label for="bukti" class="form-label">Upload Bukti Pembayaran</label>
                                    <input class="form-control" type="file" id="bukti" name="bukti"
                                        accept=".jpg,.jpeg,.png,.webp" onchange="return previewPhoto(event)" required>
                                    <small class="text-muted">Format JPG, JPEG, PNG atau WEBP. Maksimal 2 MB.</small>
                                    @error('bukti')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn text-light rounded-0 btn-lg mt-3"
                                    style="background-color: #e6820f"
                                    onclick="return confirm('Yakin Data Pembayaran Ini Akan Dikonfirmasi?')">KONFIRMASI
                                    PEMBAYARAN</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('script')
    <script>
        function previewPhoto(event) {
            if (event.target.files.length > 0) {
                var src = URL.createObjectURL(event.target.files[0]);
                var preview = document.getElementById("img-preview");
                preview.src = src;
                preview.style.display = "block";
            }
        }
    </script>
@endsection
