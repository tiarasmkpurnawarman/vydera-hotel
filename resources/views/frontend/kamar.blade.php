@extends('layouts.frontend')

@section('isi')
    {{-- heroFasilitas --}}
    <section id="hero">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show position-absolute py-3 text-center mt-3"
                role="alert" style="z-index:999; left:50%; transform:translateX(-50%)">
                {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="container d-flex align-items-center text-light justify-content-center">
            <div class="row w-100 d-flex justify-content-center align-items-center">
                <div class="col-8">
                    <div class="title text-center">
                        <h3 class="fs-1">KAMAR DI</h3>
                        <h1 class="text-center fw-normal">Vydera Hotel</h1>
                        <p class="lead text-light text-center">Temukan kenyamanan dalam setiap pilihan kamar.</p>
                    </div>
                </div>
            </div>
        </div>
</section>
    {{-- End of heroFasilitas --}}

    {{-- Room Detail --}}
    <section id="room" class="py-5">
        <div class="container text-light">
            <h1 class="text-center mb-4">Pilihan Kamar Kami</h1>
            <p class="lead text-center mb-5">Temukan beragam pilihan kamar dengan desain elegan, fasilitas modern, dan
                suasana yang nyaman. Pilih tipe kamar yang sesuai dengan kebutuhan Anda dan nikmati pengalaman menginap di
                Vydera.</p>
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
                            <button class="btn rounded-0 text-uppercase" data-bs-toggle="modal" data-bs-target="#cekModal"
                                style="background-color: rgb(255, 136, 0) !important">Cek Ketersediaan</button>
                        </div>
                    </div>
                @else
                    <div class="row align-items-center mb-5">
                        <div class="col-6 text-light ps-5">
                            <h3 class="text-info" style="color: rgb(255, 136, 0) !important">{{ $item->tipe }} Room</h3>
                            <p>{{ $item->detail }}</p>
                            <h5 class="judul-fasilitas">Fasilitas Kamar</h5>
                            <ul>
                                @foreach ($item->detailfasilitas as $fasilitas)
                                    <li>{{ $fasilitas->fasilitas->nama }}</li>
                                @endforeach
                            </ul>
                            <button class="btn rounded-0 text-uppercase" data-bs-toggle="modal" data-bs-target="#cekModal"
                                style="background-color: rgb(255, 136, 0) !important">Cek Ketersediaan</button>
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
    {{-- End of Room Detail --}}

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
                                <input type="number" class="form-control rounded-0 " name="jml_tamu" min="1" required>
                            </div>
                            <div class="col-6">
                                <label for="" class="mb-2 text-light">Jumlah Kamar</label>
                                <input type="number" class="form-control rounded-0 " name="jml_kamar" min="1" required>
                            </div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn rounded-0 fw-bold py-3 text-uppercase"
                                style="background-color: rgb(255, 136, 0) !important">Cek Ketersediaan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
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