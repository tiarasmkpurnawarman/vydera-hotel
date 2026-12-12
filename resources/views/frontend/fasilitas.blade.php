@extends('layouts.frontend')

@section('isi')
    {{-- heroFasilitas --}}
    <section id="hero">
        <div class="container d-flex align-items-center text-light justify-content-center">
            <div class="row w-100 d-flex justify-content-center align-items-center">
                <div class="col-8">
                    <div class="title text-center">
                        <h3 class="fs-1">FASILITAS</h3>
                        <h1 class="text-center fw-normal">Vydera </h1>
                        <p class="lead text-light text-center">Temukan kenyamanan dalam setiap perjalanan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- End of heroFasilitas --}}

    {{-- Statement --}}
    <section id="statement">
        <div class="container py-5">
            <h1 class="text-center mb-4">Fasilitas dan Layanan Kami</h1>
            <div class="row">
                <div class="col-12">
                    <p class="lead bg-light p-3 fst-italic fw-semibold text-center shadow">Setiap hari kita bertanya,
                        'Bagaimana kita bisa membuat pelanggan ini senang?' Bagaimana kita bisa maju dalam inovasi dengan
                        melakukan ini, karena jika tidak, orang lain akan melakukannya.</p>
                    <p>Nikmati berbagai fasilitas yang dirancang untuk melengkapi pengalaman menginap Anda. Mulai dari kolam
                        renang dengan pemandangan yang menenangkan, restoran dengan pilihan hidangan istimewa, hingga ruang
                        pertemuan untuk menunjang kebutuhan bisnis dan acara pribadi.</p>
                </div>
            </div>
        </div>
    </section>
    {{-- End of Statement --}}

    {{-- detail --}}
    <section id="detailfacilities">
        <div class="container py-5 text-light">
            <h1 class="text-center mb-5 text-light">HOTEL Vydera </h1>
            <div class="row">
                <div class="col-4">
                    <h4>Fasilitas Hotel Vydera </h4>
                    <ul>
                        @foreach ($fasilitas as $fas)
                            <li class="text-danger"><a href="" data-bs-toggle="modal" data-bs-target="#detailModal"
                                    class="text-decoration-none tombolDetail" style="color: rgb(255, 136, 0) !important"
                                    data-id="{{ $fas->id }}">{{ $fas->nama_fasilitas }}</a></li>
                        @endforeach
                    </ul>
                    {{-- <h4 class="mt-5">Guest Service</h4>
                <ul>
                    <li>24-Hour room servic</li>
                    <li>Free wireless internet access</li>
                    <li>Complimentary use of hotel bicycle</li>
                    <li>Laundry service</li>
                    <li>Tour & excursions</li>
                    <li>24 Hour concierge</li>
                    <li>Meeting facilities</li>
                    <li>E-Bike & horse cart rental</li>
                    <li>Babysitting on request</li>
                </ul> --}}
                </div>
                <div class="col-8 facilities-photos">
                    @foreach ($fasilitas as $fac)
                        @if ($fac->status == 'aktif')
                            <img src="/storage/fasilitas_hotel/{{ $fac->photo }}" alt="">
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    {{-- end of detail --}}

    {{-- tagline --}}
    {{-- <section id="tagline">
    <div class="container p-5">
        <p class="text-center">Kepuasan pelanggan adalah prioritas kami. Itulah sebabnya kami menjamin layanan pelanggan 360°</p>
    </div>
</section> --}}
    {{-- end of tagline --}}

    <!-- Modal -->
    <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="detailModalLabel">Kolam Renang</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <img src="" alt="" class="img">
                    </div>
                    <div class="row detail">
                        <p class="text-center mt-3">Kolam Renang di Cristal Hotel adalah fasilitas rekreasi yang menawarkan
                            pengalaman berenang yang menyenangkan dan tempat yang ideal untuk berenang, relaksasi, dan
                            menikmati waktu bersama keluarga atau teman.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $('.tombolDetail').on('click', function(event) {
            const id = $(this).data('id');
            const title = $('#detailModalLabel')
            const detail = $('#detailModal .modal-body .detail p')
            const gambar = $('#detailModal .modal-body .gambar .img')
            title.html('');
            detail.html('');
            gambar.html('');
            $.ajax({
                url: 'http://127.0.0.1:8000/getFasilitashById',
                data: {
                    id: id
                },
                method: 'post',
                dataType: 'json',
                success: function(data) {
                    console.info(data);

                    $('#detailModalLabel').html('Detail ' + data.nama_fasilitas);
                    $('#detailModal .modal-body img').attr('src', '/storage/fasilitas_hotel/' + data
                        .photo);
                    $('#detailModal .modal-body .detail p').html(data.keterangan);
                }
            });
        });
    </script>
@endsection
