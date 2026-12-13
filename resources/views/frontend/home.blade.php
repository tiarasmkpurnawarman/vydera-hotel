@extends('layouts.frontend')

@section('isi')
    {{-- Hero Image --}}
    <section id="hero">
        @if (session('info'))
            <div class="alert alert-warning alert-dismissible fade show position-absolute py-4 text-center mt-3"
                role="alert" style="z-index:999; left:50%; transform:translateX(-50%)">
                <strong>Selamat!</strong> {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="container d-flex align-items-center text-light justify-content-center">
            <div class="row w-100 d-flex justify-content-center align-items-center">
                <div class="col-12">
                    <div class="title">
                        <h1 class="text-center fw-normal">Vydera Hotel</h1>
                        <p class="lead text-light text-center">Temukan kenyamanan dalam setiap perjalanan.</p>
                    </div>
                </div>
                {{-- <div class="col-5 p-5">
                    <form action="/cekkamar" class="p-4 shadow" method="POST">
                        @csrf
                        <h3 class="text-warning mb-3">Reservasi</h3>
                        <div class="form-group mb-3">
                            <label for="" class="mb-2">Tanggal Datang</label>
                            <input type="date" class="form-control rounded-0 " name="tgl_datang" id="tgl_datang" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="" class="mb-2">Tanggal Pulang</label>
                            <input type="date" class="form-control rounded-0 " name="tgl_pulang" id="tgl_pulang" required disabled>
                        </div>
                        <div class="form-group row mb-4">
                            <div class="col-6">
                                <label for="" class="mb-2">Jumlah Tamu</label>
                                <input type="number" class="form-control rounded-0 " name="jml_tamu" required>
                            </div>
                            <div class="col-6">
                                <label for="" class="mb-2">Jumlah Kamar</label>
                                <input type="number" class="form-control rounded-0 " name="jml_kamar" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-warning rounded-0 fw-bold">Check Availabilty</button>
                    </form>
                </div> --}}
            </div>
        </div>
    </section>
    {{-- Split of Hero Image --}}


    {{-- Form Pemesanan --}}
    <section id="form">
        <div class="container-fluid">
            <div class="container">
                <form action="/cekkamar" method="POST">
                    @csrf
                    <div class="row align-items-center">
                        <div class="col-3">
                            <div class="form-group mt-5 mb-3">
                                <label for="" class="mb-2 text-light">Tanggal Datang</label>
                                <input type="date" class="form-control rounded-0 " name="tgl_datang" id="tgl_datang"
                                    required>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="form-group mt-5 mb-3">
                                <label for="" class="mb-2 text-light">Tanggal Pulang</label>
                                <input type="date" class="form-control rounded-0 " name="tgl_pulang" id="tgl_pulang"
                                    required disabled>
                            </div>
                        </div>
                        <div class="col-2 mt-5 mb-3">
                            <label for="" class="mb-2 text-light">Jumlah Tamu</label>
                            <input type="number" class="form-control rounded-0 " name="jml_tamu" required>
                        </div>
                        <div class="col-2 mt-5 mb-3">
                            <label for="" class="mb-2 text-light">Jumlah Kamar</label>
                            <input type="number" class="form-control rounded-0 " name="jml_kamar" required>
                        </div>
                        <div class="col-2 mt-5">
                            <button type="submit" class="btn rounded-0 fw-bold"
                                style="background-color: rgb(255, 136, 0) !important">Cek Ketersediaan</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </section>
    {{-- End Of Form Pemesanan --}}
    {{-- About --}}
    <section id="about" class="py-5 mb-0">
        <div class="container py-5 mb-0">
            <h1 class="text-center text-light  mb-4">ABOUT US</h1>
            <p class="lead text-center text-light">Vydera Hotel menghadirkan pengalaman menginap yang memadukan keindahan
                arsitektur klasik, sentuhan interior modern, dan suasana tepi laut yang menenangkan. Dengan desain yang
                elegan serta pemandangan alam yang memikat, Vydera Hotel menawarkan suasana yang hangat dan eksklusif untuk
                menikmati waktu istirahat yang berkualitas.</p>
            <p class="lead text-center text-light">Setiap kamar dirancang dengan memperhatikan kenyamanan dan kebutuhan para
                tamu, mulai dari tempat tidur yang nyaman, interior yang berkelas, hingga fasilitas modern yang menunjang
                aktivitas selama menginap. Para tamu juga dapat menikmati berbagai fasilitas unggulan, seperti kolam renang
                terbuka dengan pemandangan laut, restoran dengan beragam pilihan hidangan, layanan spa dan relaksasi, pusat
                kebugaran, serta ruang pertemuan untuk berbagai kebutuhan bisnis dan acara istimewa.</p>
        </div>
    </section>
    {{-- End of About --}}

    {{-- Fasilitas --}}
    <div id="fasilitas" class="mt-0 mb-0 py-5">
        <h1 class="text-center">FASILITAS YANG TERSEDIA </h1>
        <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @php
                    $chunks = $fasilitas->where('status', 'aktif')->chunk(3);
                    $first = true;
                @endphp

                {{-- slide --}}
                @foreach ($chunks as $chunk)
                    <div class="carousel-item    {{ $first ? 'active' : '' }} ">
                        <div class="container py-4">
                            <div class="row row-cols-1 row-cols-md-3 g-4">
                                @foreach ($chunk as $fas)
                                    <div class="col">
                                        <div class="card h-100 text-center p-1">
                                            <img src="{{ asset('storage/fasilitas_hotel/' . $fas->photo) }}"
                                                class="card-img-top" style="object-fit: cover; height: 200px"
                                                alt="{{ $fas->nama_fasilitas }}">
                                            <div class="card-body">
                                                <h5 class="card-title">{{ $fas->nama_fasilitas }}</h5>
                                                <p class="mt-3">{{ $fas->keterangan }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

            <button class="carousel-control-prev text-warning" type="button" data-bs-target="#carouselExample"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon " aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next text-warning" type="button" data-bs-target="#carouselExample"
                data-bs-slide="next">
                <span class="carousel-control-next-icon " aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    {{-- End of Fasilitas --}}

    {{-- Room --}}
    <section id="room" class="py-5">
        <div class="container">
            @foreach ($kamar as $index => $item)
                @if ($index % 2 == 0)
                    <div class="row align-items-center mb-5">
                        <div class="col-6">
                            <img src="storage/kamar/{{ $item->photo }}" class="w-100"
                                style="height: 400px; object-fit: cover;">
                        </div>
                        <div class="col-6 text-light ps-5">
                            <h3 class="text-info" style="color: rgb(255, 136, 0) !important">{{ $item->tipe }} Room</h3>
                            <p>{{ $item->detail }}</p>
                            <h5 class="judul-fasilitas">Fasilitas Kamar</h5>
                            <ul>
                                @foreach ($item->detailfasilitas as $fasilitas)
                                    <li>{{ $fasilitas->fasilitas->nama }}</li>
                                @endforeach
                            </ul>
                            <button class="btn rounded-0 text-uppercase" data-bs-toggle="modal"
                                data-bs-target="#cekModal" style="background-color: rgb(255, 136, 0) !important">Cek
                                Ketersediaan</button>
                        </div>
                    </div>
                @else
                    <div class="row align-items-center mb-5">
                        <div class="col-6 text-light ps-5">
                            <h3 class="text-info" style="color: rgb(255, 136, 0) !important">{{ $item->tipe }} Room
                            </h3>
                            <p>{{ $item->detail }}</p>
                            <h5 class="judul-fasilitas">Fasilitas Kamar</h5>
                            <ul>
                                @foreach ($item->detailfasilitas as $fasilitas)
                                    <li>{{ $fasilitas->fasilitas->nama }}</li>
                                @endforeach
                            </ul>
                            <button class="btn rounded-0 text-uppercase" data-bs-toggle="modal"
                                data-bs-target="#cekModal" style="background-color: rgb(255, 136, 0) !important">Cek
                                Ketersediaan</button>
                        </div>
                        <div class="col-6">
                            <img src="storage/kamar/{{ $item->photo }}" class="w-100"
                                style="height: 400px; object-fit: cover;">
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </section>
    {{-- End of Room --}}

    {{-- Testimony --}}
    {{-- <section id="testimony" class=" py-5">
        <div class="container py-5">
            <h1 class="text-center text-uppercase mb-5">What People Says</h1>
            <div id="carouselExampleRide" class="carousel slide" data-bs-ride="true">
                <div class="carousel-inner">
                  <div class="carousel-item active">
                    <div class="row">
                        <div class="col-4">
                            <div class="card p-3 rounded shadow">
                                <i class="fas fa-quote-right text-primary mb-2"></i>
                                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Voluptas adipisci minus repellendus consequuntur iusto nesciunt quaerat asperiores ipsum, enim nulla molestiae dolorum libero quis nostrum culpa eligendi quo neque distinctio cumque? Ea debitis ducimus eveniet culpa soluta aliquam necessitatibus veniam illo, voluptatem nemo aperiam id velit vitae sed asperiores optio?</p>
                                <div class="card-footer d-flex">
                                    <img src="/images/person1.jpg" alt="person1.jpg" class="rounded-circle" style="width: 50px; height: 50px">
                                    <div class="detail ms-3">
                                        <h5 class="m-0">Alexandria</h5>
                                        <p class="m-0">Borobudur Executive Manager</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card p-3 rounded shadow">
                                <i class="fas fa-quote-right text-primary mb-2"></i>
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nisi modi corrupti reprehenderit dignissimos! Consectetur dolorum, aspernatur explicabo maxime iste iusto beatae repudiandae exercitationem tempore atque recusandae quo vel commodi velit dolorem? Omnis maxime minima suscipit ea dolor nisi, officia quibusdam, deserunt dolores voluptate ratione amet distinctio! Deleniti veritatis quidem suscipit, impedit error asperiores itaque animi, nihil, similique consequuntur minus excepturi!</p>
                                <div class="card-footer d-flex">
                                    <img src="/images/person2.jpg" alt="person2.jpg" class="rounded-circle" style="width: 50px; height: 50px">
                                    <div class="detail ms-3">
                                        <h5 class="m-0">Emily Brailse</h5>
                                        <p class="m-0">Popular Actress</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card p-3 rounded shadow">
                                <i class="fas fa-quote-right text-primary mb-2"></i>
                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Veritatis, adipisci soluta aperiam quidem, voluptates numquam aliquam ducimus sint, beatae corporis ea fuga deserunt aliquid molestiae? Ratione laborum error, eum dolorem tempore officia repellat eligendi cum soluta cumque autem omnis molestias eius quibusdam facere beatae repudiandae debitis animi doloribus fuga reprehenderit quo, numquam blanditiis illum. Nesciunt.</p>
                                <div class="card-footer d-flex">
                                    <img src="/images/person3.jpg" alt="person3.jpg" class="rounded-circle" style="width: 50px; height: 50px">
                                    <div class="detail ms-3">
                                        <h5 class="m-0">Jack Rodriguez</h5>
                                        <p class="m-0">Professional Football Player</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                  </div>
                  <div class="carousel-item">
                    <div class="row">
                        <div class="col-4">
                            <div class="card p-3 rounded shadow">
                                <i class="fas fa-quote-right text-primary mb-2"></i>
                                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Voluptas adipisci minus repellendus consequuntur iusto nesciunt quaerat asperiores ipsum, enim nulla molestiae dolorum libero quis nostrum culpa eligendi quo neque distinctio cumque? Ea debitis ducimus eveniet culpa soluta aliquam necessitatibus veniam illo, voluptatem nemo aperiam id velit vitae sed asperiores optio?Lorem ipsum dolor sit amet.</p>
                                <div class="card-footer d-flex">
                                    <img src="/images/person4.jpg" alt="person4.jpg" class="rounded-circle" style="width: 50px; height: 50px">
                                    <div class="detail ms-3">
                                        <h5 class="m-0">Nathan Straight</h5>
                                        <p class="m-0">Executive Manager Sampoerna</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card p-3 rounded shadow">
                                <i class="fas fa-quote-right text-primary mb-2"></i>
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nisi modi corrupti reprehenderit dignissimos! Consectetur dolorum, aspernatur explicabo maxime iste iusto beatae repudiandae exercitationem tempore atque recusandae quo vel commodi velit dolorem? Omnis maxime minima suscipit ea dolor nisi, officia quibusdam, deserunt dolores voluptate ratione amet distinctio! Deleniti veritatis quidem suscipit, impedit error asperiores itaque animi, nihil, similique consequuntur minus excepturi!</p>
                                <div class="card-footer d-flex">
                                    <img src="/images/person5.jpg" alt="person5.jpg" class="rounded-circle" style="width: 50px; height: 50px">
                                    <div class="detail ms-3">
                                        <h5 class="m-0">Charlos Albiel</h5>
                                        <p class="m-0">Popular Asian Actor</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card p-3 rounded shadow">
                                <i class="fas fa-quote-right text-primary mb-2"></i>
                                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Veritatis, adipisci soluta aperiam quidem, voluptates numquam aliquam ducimus sint, beatae corporis ea fuga deserunt aliquid molestiae? Ratione laborum error, eum dolorem tempore officia repellat eligendi cum soluta cumque autem omnis molestias eius quibusdam facere beatae repudiandae debitis animi doloribus fuga reprehenderit quo, numquam blanditiis illum. Nesciunt.</p>
                                <div class="card-footer d-flex">
                                    <img src="/images/person6.jpg" alt="person6.jpg" class="rounded-circle" style="width: 50px; height: 50px">
                                    <div class="detail ms-3">
                                        <h5 class="m-0">Mohini Dey</h5>
                                        <p class="m-0">Bassist Player</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                  </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
              </div>
        </div>
    </section> --}}
    {{-- End of Testimony --}}

    <!-- Modal -->
    <div class="modal fade" id="cekModal" tabindex="-1" aria-labelledby="cekModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-4" id="cekModalLabel">Cek Reservasi</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/cekkamar" class="p-4 shadow bg-black" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="" class="mb-2 text-light">Tanggal Datang</label>
                            <input type="date" class="form-control rounded-0 tgl_datang " name="tgl_datang" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="" class="mb-2 text-light">Tanggal Pulang</label>
                            <input type="date" class="form-control rounded-0 tgl_pulang " name="tgl_pulang" required
                                disabled>
                        </div>
                        <div class="form-group row mb-4">
                            <div class="col-6">
                                <label for="" class="mb-2 text-light">Jumlah Tamu</label>
                                <input type="number" class="form-control rounded-0 " name="jml_tamu" required>
                            </div>
                            <div class="col-6">
                                <label for="" class="mb-2 text-light">Jumlah Kamar</label>
                                <input type="number" class="form-control rounded-0 " name="jml_kamar" required>
                            </div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn rounded-0 fw-bold py-3 text-uppercase"
                                style="background-color: orange !important">Cek Ketersediaan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $('#tgl_datang').on('change', function() {
            const tglDatang = $(this).val();
            if (tglDatang != null) {
                $('#tgl_pulang').removeAttr('disabled');
            }
        });
        $('#tgl_pulang').on('change', function() {
            const tglDatang = $('#tgl_datang').val();
            const tglPulang = $(this).val();
            if (tglPulang <= tglDatang) {
                alert('Tanggal Pulang harus lebih besar dari tanggal datang!!');
                $(this).val('');
                return false;
            }
        });

        $('.tgl_datang').on('change', function() {
            const tglDatang = $(this).val();
            if (tglDatang != null) {
                $('.tgl_pulang').removeAttr('disabled');
            }
        });
        $('.tgl_pulang').on('change', function() {
            const tglDatang = $('.tgl_datang').val();
            const tglPulang = $(this).val();
            if (tglPulang <= tglDatang) {
                alert('Tanggal Pulang harus lebih besar dari tanggal datang!!');
                $(this).val('');
                return false;
            }
        });
    </script>
@endsection