<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item navbar-brand-mini-wrapper">
            <a class="nav-link navbar-brand brand-logo-mini" href="/dashboard"><img src="/images/	logo-hotel.png"
                    alt="logo" /></a>
        </li>
        <li class="nav-item nav-profile">
            <a href="" class="nav-link">
                <div class="profile-image">
                    <img class="img-xs rounded-circle"
                        src="{{ asset('storage/profile/' . auth('admin')->user()->photo) }}" alt="profile image">
                    <div class="dot-indicator bg-success"></div>
                </div>
                <div class="text-wrap mt-3">
                    <p class="profile-name">{{ auth('admin')->user()->nama }}</p>
                    <p class="designation">{{ auth('admin')->user()->level }}</p>
                </div>
            </a>
        </li>
        <li class="nav-item nav-category">
            <span class="nav-link">Dashboard</span>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/dashboard">
                <span class="menu-title">Dashboard</span>
                <i class="icon-screen-desktop menu-icon"></i>
            </a>
        </li>
        <li class="nav-item nav-category"><span class="nav-link">Master Data</span></li>

        @php
    $pesanMasuk = \App\Models\Pesan::whereNotNull('pelanggan_id')
        ->where(function ($query) {
            $query->whereNull('balasan')
                ->orWhereHas('chatTerakhir', function ($chat) {
                    $chat->where('pengirim', 'pelanggan');
                });
        })->count();
        @endphp
        <li class="nav-item">
            <a class="nav-link" href="/pesan">
                <span class="menu-title">
                    Pesan Masuk
                    @if($pesanMasuk > 0)
                        <span class="badge bg-danger rounded-pill ms-2">
                            {{ $pesanMasuk }}
                        </span>
                    @endif
                </span>
                <i class="icon-envelope menu-icon"></i>
            </a>
        </li>
        
        @if (auth('admin')->user()->level == 'admin')
            <li class="nav-item">
                <a class="nav-link" href="/user">
                    <span class="menu-title">Data User</span>
                    <i class="icon-user menu-icon"></i>
                </a>
            </li>
        @endif

       

        <li class="nav-item">
            <a class="nav-link" href="/kamar">
                <span class="menu-title">Data Kamar</span>
                <i class="icon-layers menu-icon"></i>
            </a>
        </li>

        @if (auth('admin')->user()->level == 'admin')
            <li class="nav-item">
                <a class="nav-link" href="/fasilitaskamar">
                    <span class="menu-title">Data Fasilitas Kamar</span>
                    <i class="icon-list menu-icon"></i>
                </a>
            </li>
        @endif

        <li class="nav-item">
            <a class="nav-link" href="/fasilitashotel">
                <span class="menu-title">Data Fasilitas Hotel</span>
                <i class="icon-list menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/pelanggan">
                <span class="menu-title">Data Pelanggan</span>
                <i class="icon-people menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/tamu">
                <span class="menu-title">Data Tamu</span>
                <i class="icon-people menu-icon"></i>
            </a>
        </li>

        <li class="nav-item nav-category"><span class="nav-link">Resepsionis</span></li>
        <li class="nav-item">
            <a class="nav-link" href="/reservasi">
                <span class="menu-title">Reservasi</span>
                <i class="icon-event menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="/laporan">
                <span class="menu-title">Laporan</span>
                <i class="icon-folder menu-icon"></i>
            </a>
        </li>
    </ul>
</nav>
