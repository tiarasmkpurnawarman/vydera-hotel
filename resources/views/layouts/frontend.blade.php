<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="/images/	logo-hotel.png">
    <title>{{ $title }}</title>
    <link href="/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/vendor/fontawesome/css/all.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/home.css">

</head>

<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <img src="/images/logo-hotel.png" alt="Vydera Hotel">
                <span class="nama-hotel">Vydera Hotel</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item me-4 ms-5">
                        <a class="nav-link {{ $active == 'home' ? 'active' : '' }}" aria-current="page"
                            href="/">Beranda</a>
                    </li>
                    <li class="nav-item me-4 ms-5">
                        <a class="nav-link {{ $active == 'kamar' ? 'active' : '' }}" href="/rooms">Kamar</a>
                    </li>
                    <li class="nav-item me-4 ms-5">
                        <a class="nav-link {{ $active == 'fasilitas' ? 'active' : '' }}"
                            href="/facilities">Fasilitas</a>
                    </li>
                    <li class="nav-item me-4 ms-5">
                        <a class="nav-link {{ $active == 'kontak' ? 'active' : '' }}" href="/kontak">Kontak Kami</a>
                    </li>
                </ul>
                <div class="tombol d-flex align-items-center">
                    @auth('web')
                        @php
                            $pesan = \App\Models\Reservasi::where('pelanggan_id', auth()->user()->id)
                                ->where('status', 'dipesan')
                                ->get();
                            $jmlNotif = $pesan->count();
                        @endphp
                        <a href="/getreservasi"
                            class="d-flex text-decoration-none align-items-center me-3 position-relative">
                            <i class="fas fa-bell fs-3 me-2" style="color: rgb(255, 213, 0) !important"></i>
                            @if ($jmlNotif > 0)
                                <sup class="badge text-bg-danger rounded-pill position-absolute"
                                    style="top: 2px; left: 7px;"
                                    title="{{ $jmlNotif }} Pesanan Kamar Anda Belum Dibayar Cek Sekarang!!">{{ $jmlNotif }}</sup>
                            @endif
                            <div class="notif">
                                <span class="text-light">Reservasi Anda</span>
                                <hr class="m-0 text-light">
                                <span style="color: rgb(255, 136, 0) !important">{{ auth()->user()->nama }}</span>
                            </div>
                        </a>
                        <a href="/logoutuser" class="btn rounded-0 shadow fw-bold px-4"
                            style="background-color: rgb(255, 136, 0) !important">LOGOUT</a>
                    @elseif(Auth::guard('web')->guest())
                        @auth('admin')
                            <a href="/dashboard" class="btn btn-success rounded-0 shadow fw-bold px-4 me-2">DASHBOARD</a>
                            <a href="/logout" class="btn btn-warning rounded-0 shadow fw-bold px-4">LOGOUT</a>
                        @else
                            <a href="/loginuser" class="btn rounded-0 shadow fw-bolf px-4 text-light"
                                style="background-color: rgb(255, 136, 0) !important">LOGIN</a>
                        @endauth
                    @endauth
                </div>
            </div>
        </div>
    </nav>
    {{-- Navbar --}}

    {{-- Content --}}
    {{-- ini adalah section yang diincludekan --}}
    @yield('isi')
    {{-- End of Content --}}

    {{-- Footer --}}
    <footer>
        <hr style="color: orange !important">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-5">
                    <img src="/images/	logo-hotel.png" alt="" style="width: 200px">
                    <p class="text-light"> Kenyamanan dan keindahan dalam setiap momen menginap. <br> Vydera </p>
                </div>
                <div class="col-4">
                    <ul class="list-unstyled">
                        <li class="text-light mb-2">
                            <i class="fas fa-phone text-info" style="color: orange !important"></i>
                            <span class="ms-2"> +62 812-0000-0000</span>
                        </li>
                        <li class="text-light mb-2">
                            <i class="fas fa-map-marker-alt text-info" style="color: orange !important"></i>
                            <span class="ms-2"> Jl. Pesisir Indah No. 18, Bali, Indonesia</span>
                        </li>
                        <li class="text-light">
                            <i class="fas fa-envelope text-info" style="color: orange !important"></i>
                            <span class="ms-2">VyderaHotel@gmail.com</span>
                        </li>
                    </ul>
                </div>
                <div class="col-3">
                    <h4 class="text-light">Share and Like</h4>
                    <div class="socmed">
                        <i class="fab fa-facebook-square text-primary"></i>
                        <i class="fab fa-instagram-square text-danger"></i>
                        <i class="fab fa-tiktok text-light"></i>
                        <i class="fab fa-telegram-plane text-info"></i>
                        <i class="fab fa-youtube text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    {{-- End of Footer --}}
    <script src="/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="/js/jquery-3.7.1.min.js"></script>
    @yield('script')

</body>

</html>
