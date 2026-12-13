<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Vydera Hotel</title>
    <link rel="icon" href="/images/logo-hotel.png">
    <link href="/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/vendor/fontawesome/css/all.css" rel="stylesheet">
    <style>
        body{
            background-color: #f5f3ee;
            color: #30364D;
            font-family: Arial, sans-serif;
            font-size: 15px;
        }
        .invoice{
            max-width: 900px;
            margin: 30px auto;
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .header-invoice{
            border-bottom: 2px solid #537B71;
            padding-bottom: 20px;
        }
        .nama-hotel{
            font-family: Georgia, serif;
            font-size: 36px;
            color: #30364D;
            margin-bottom: 5px;
        }
        .logo-hotel{
            width: 100px;
            height: 90px;
            object-fit: contain;
        }
        .alamat{
            font-size: 14px;
            color: #666666;
        }
        .judul{
            font-size: 20px;
            font-weight: 600;
            color: #30364D;
        }
        .kode{
            background-color: #edf3f1;
            color: #426B60;
            padding: 15px;
            border-radius: 8px;
        }
        .tanggal{
            border-left: 3px solid #537B71;
            padding-left: 15px;
        }
        .tanggal h5{
            font-size: 18px;
            font-weight: 600;
            color: #30364D;
        }
        .tanggal span{
            color: #537B71;
            font-size: 14px;
        }
        .table th{
            background-color: #30364D;
            color: #ffffff;
            padding: 13px;
            font-size: 14px;
        }
        .table td{
            padding: 13px;
            font-size: 14px;
            vertical-align: middle;
        }
        .total{
            background-color: #edf3f1;
            padding: 16px;
            border-radius: 8px;
            color: #426B60;
        }
        .kebijakan{
            font-size: 14px;
            color: #555555;
            line-height: 1.8;
        }
        .footer-invoice{
            border-top: 1px solid #dddddd;
            padding-top: 20px;
            font-size: 14px;
        }
        .footer-invoice i{
            color: #537B71;
        }
        .btn-cetak{
            background-color: #537B71;
            color: #ffffff;
            padding: 10px 25px;
            border-radius: 6px;
            border: none;
        }
        .btn-cetak:hover{
            background-color: #426B60;
            color: #ffffff;
        }
        .btn-kembali{
            background-color: #30364D;
            color: #ffffff;
            padding: 10px 25px;
            border-radius: 6px;
        }
        .btn-kembali:hover{
            background-color: #242B3D;
            color: #ffffff;
        }
        @media print{
            body{
                background-color: #ffffff;
                font-size: 12px;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
            .invoice{
                width: 100%;
                max-width: 100%;
                margin: 0;
                padding: 10px;
                box-shadow: none;
                border-radius: 0;
            }
            .tombol{
                display: none !important;
            }
            .footer-invoice{
                break-inside: avoid;
            }
        }
        @media(max-width: 576px){
            .invoice{
                padding: 18px;
                margin: 10px;
            }
            .nama-hotel{
                font-size: 26px;
            }
            .logo-hotel{
                width: 70px;
                height: 70px;
            }
        }
    </style>
</head>
<body>
    @php
        $datang = \Carbon\Carbon::parse($reservasi->tgl_datang)->locale('id');
        $pulang = \Carbon\Carbon::parse($reservasi->tgl_pulang)->locale('id');
        $batas = $datang->copy()->subDay();
        $malam = (int) $datang->diffInDays($pulang);
    @endphp
    <div class="container">
        <div class="invoice">
            <div class="header-invoice">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h1 class="nama-hotel">Vydera Hotel</h1>
                        <p class="alamat mb-1">Jl. Pesisir Indah No. 18, Bali, Indonesia</p>
                        <p class="alamat mb-1">+62 812-0000-0000</p>
                        <p class="alamat mb-0">VyderaHotel@gmail.com</p>
                    </div>
                    <div class="col-3 text-end">
                        @if(is_file(public_path('images/logo-hotel.png')))
                            <img src="{{ asset('images/logo-hotel.png') }}" class="logo-hotel" alt="Vydera Hotel">
                        @endif
                    </div>
                </div>
            </div>
            <div class="row align-items-center my-4">
                <div class="col-md-6 mb-3">
                    <h3 class="judul">Voucher Reservasi</h3>
                    <p class="mb-1 text-secondary">Terima kasih telah memilih Vydera Hotel.</p>
                    <p class="mb-0 text-secondary">Simpan voucher ini sebagai bukti reservasi Anda.</p>
                </div>
                <div class="col-md-6">
                    <div class="kode text-center">
                        <p class="mb-1">Kode Reservasi</p>
                        <h5 class="fw-bold mb-0">{{ $reservasi->kode }}</h5>
                    </div>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-6">
                    <div class="tanggal">
                        <p class="mb-1">Check-in</p>
                        <h5 class="mb-1">{{ $datang->isoFormat('DD MMMM YYYY') }}</h5>
                        <span>
                            <i class="fas fa-clock me-1"></i>14.00 WITA
                        </span>
                    </div>
                </div>
                <div class="col-6">
                    <div class="tanggal">
                        <p class="mb-1">Check-out</p>
                        <h5 class="mb-1">{{ $pulang->isoFormat('DD MMMM YYYY') }}</h5>
                        <span>
                            <i class="fas fa-clock me-1"></i>12.00 WITA
                        </span>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <h3 class="judul mb-3">Detail Pesanan</h3>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pemesan</th>
                            <th>Tipe Kamar</th>
                            <th>Jumlah Kamar</th>
                            <th>Jumlah Tamu</th>
                            <th>Durasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>{{ $reservasi->pelanggan->nama ?? '-' }}</td>
                            <td>{{ $reservasi->kamar->tipe ?? '-' }}</td>
                            <td>{{ $reservasi->jml_kamar }} Kamar</td>
                            <td>{{ $reservasi->jml_tamu }} Orang</td>
                            <td>{{ $malam }} Malam</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="total d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Total Pembayaran</h5>
                <h5 class="fw-bold mb-0">
                    Rp{{ number_format($reservasi->total_bayar, 0, ',', '.') }}
                </h5>
            </div>
            <div class="row mt-4">
                <div class="col-6">
                    <p class="fw-bold mb-1">Status Reservasi</p>
                    <p class="mb-0 text-capitalize">{{ $reservasi->status }}</p>
                </div>
                <div class="col-6">
                    <p class="fw-bold mb-1">Tanggal Reservasi</p>
                    <p class="mb-0">
                        {{ \Carbon\Carbon::parse($reservasi->tgl_reservasi)->locale('id')->isoFormat('DD MMMM YYYY') }}
                    </p>
                </div>
            </div>
            <hr class="my-4">
            <h3 class="judul mb-3">Kebijakan Reservasi</h3>
            <ul class="kebijakan ps-3">
                <li>Pembatalan reservasi tidak dikenakan biaya hingga {{ $batas->isoFormat('DD MMMM YYYY') }} pukul 12.59 WITA.</li>
                <li>Pembatalan atau perubahan reservasi mulai {{ $batas->isoFormat('DD MMMM YYYY') }} pukul 13.00 WITA dikenakan biaya sebesar Rp500.000.</li>
                <li>Reservasi tidak dapat dibatalkan mulai {{ $datang->isoFormat('DD MMMM YYYY') }} pukul 13.00 WITA.</li>
                <li>Perubahan jadwal menginap dapat dilakukan sebelum tanggal kedatangan sesuai dengan ketersediaan kamar.</li>
                <li>Seluruh waktu yang tercantum mengikuti waktu setempat.</li>
            </ul>
            <div class="footer-invoice mt-4">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p class="fw-bold mb-2">
                            <i class="fas fa-print me-2"></i>Informasi Check-in
                        </p>
                        <p class="text-secondary mb-0">
                            Tunjukkan voucher reservasi dan kartu identitas yang berlaku kepada petugas resepsionis saat melakukan check-in.
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p class="fw-bold mb-2">
                            <i class="fas fa-headset me-2"></i>Hubungi Kami
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-phone me-2"></i>+62 812-0000-0000
                        </p>
                        <p class="mb-0">
                            <i class="fas fa-envelope me-2"></i>VyderaHotel@gmail.com
                        </p>
                    </div>
                </div>
            </div>
            <div class="tombol d-flex justify-content-between mt-4">
                <a href="/getreservasi" class="btn btn-kembali">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
                <button type="button" class="btn btn-cetak" onclick="window.print()">
                    <i class="fas fa-print me-2"></i>Cetak Invoice
                </button>
            </div>
        </div>
    </div>
    <script src="/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>