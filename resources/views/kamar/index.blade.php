@extends('layouts.backend')

@push('custom_css')
<style>
    .gambar.col-6>.row>.col-6>a {
        position: relative;
    }

    .gambar.col-6>.row>.col-6>a>.image {
        height: 180px;
        width: 100%;
        object-fit: cover;
    }

    .gambar.col-6>.row>.col-6>a>.middle>img {
        height: 180px;
        object-fit: contain;
    }

    .gambar.col-6>.row>.col-6>a>.middle {
        opacity: 0;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        -ms-transform: translate(-50%, -50%);
        text-align: center;

        mix-blend-mode: multiply;
    }

    .gambar.col-6>.row>.col-6>a:hover .image {
        opacity: 0.3 !important;
    }

    .gambar.col-6>.row>.col-6>a:hover .middle {
        opacity: 1 !important;
    }

    .ruang>.col-3>.card>a {
        position: relative;
    }

    .ruang>.col-3>.card>a>.middle {
        opacity: 0;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        -ms-transform: translate(-50%, -50%);
        text-align: center;
        mix-blend-mode: multiply;
    }

    .ruang>.col-3>.card>a:hover .card-header,
    .ruang>.col-3>.card>a:hover .card-body {
        opacity: 0.7 !important;
    }

    .ruang>.col-3>.card>a:hover .middle {
        opacity: 1 !important;
    }
</style>
@endpush


@section('content')

    <div class="row p-4 bg-secondary rounded-5">

        {{-- Tampilkan Erorr --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        {{-- End Of Error --}}

        @if (session('info'))
            <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(auth('admin')->user()->level == 'admin')
        <div class="col-12 mb-3">
            <a href="/kamar/create" class="btn btn-light shadow rounded-5">
                <i class="fa fa-plus"></i> Tambah Data Kamar
            </a>
        </div>
        @endif

        @foreach ($rooms as $room)
            <div class="col-4 mb-3">
                <div class="card p-2 position-relative rounded-5">
                    <span class="badge bg-info text-light position-absolute fs-6 rounded-pill"
                        style="top: 15px; right: 15px">Rp. {{ number_format($room->harga, 2, ',', '.') }} / hari</span>
                    <img src="{{ asset('storage/kamar/' . $room->photo) }}" alt="" class="card-img-top rounded-5"
                        style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $room->tipe }} Room</h5>
                        <p class="card-text">{{ substr($room->detail, 0, 150) }} ...</p>
                        <table>
                            <tr>
                                <td width="100px">Available</td>
                                <td width="20px">:</td>
                                @php
                                    $available = \App\Models\DetailKamar::where('status', 'nonaktif')
                                        ->where('kamar_id', $room->id)
                                        ->get();
                                @endphp
                                <td>{{ $available->count() }} rooms</td>
                            </tr>
                            <tr>
                                <td>Used</td>
                                <td>:</td>
                                @php
                                    $used = \App\Models\DetailKamar::where('status', 'aktif')
                                        ->where('kamar_id', $room->id)
                                        ->get();
                                @endphp
                                <td>{{ $used->count() }} rooms</td>
                            </tr>
                            <tr>
                                <td>Total</td>
                                <td>:</td>
                                <td>{{ $available->count() + $used->count() }} rooms</td>
                            </tr>
                            <tr>
                                <td>Status saat ini</td>
                                <td>:</td>
                                <td>
                                    @if ($available->count() + $used->count() == 0)
                                        <span class="badge bg-secondary">Belum Ada Kamar</span>
                                    @elseif ($available->count() == 0)
                                        <span class="badge bg-danger">Penuh</span>
                                    @else
                                        <span class="badge bg-success">Tersedia</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                        <div class="rating d-flex gap-3 mt-3">
                            <i class="fa fa-star fs-3" style="color: #e6b800;"></i>
                            <i class="fa fa-star fs-3" style="color: #e6b800;"></i>
                            <i class="fa fa-star fs-3" style="color: #e6b800;"></i>
                            <i class="fa fa-star fs-3" style="color: #e6b800;"></i>
                            <i class="fa fa-star fs-3" style="color: #e6b800;"></i>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="tombol mt-2 @if(auth('admin')->user()->level == 'admin') justify-content-between @else justify-content-center @endif  d-flex">
                            <button type="button" class="btn btn-info btn-sm rounded-5 tombolDetail" data-bs-toggle="modal"
                                data-bs-target="#exampleModal" data-id="{{ $room->id }}">
                                <i class="icon-plus"></i> Detail
                            </button>

                            @if(auth('admin')->user()->level == 'admin')
                            <a href="/kamar/edit/{{ $room->id }}" class="btn btn-success btn-sm rounded-5">
                                <i class="icon-check"></i> Edit
                            </a>
                            <a href="/kamar/delete/{{ $room->id }}" class="btn btn-danger btn-sm rounded-5">
                                <i class="icon-trash"></i> Delete
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Detail Modal --}}
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
        data-bs-backdrop="static">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Deluxe Room Detail</h1>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-6 detail">
                            <p>Nikmati pengalaman menginap yang nyaman di Vydera Hotel dengan desain interior
                                elegan dan suasana yang menenangkan. Setiap kamar dilengkapi dengan fasilitas
                                modern, tempat tidur berkualitas, serta area istirahat yang dirancang untuk
                                memberikan kenyamanan maksimal. Pilihan ideal untuk perjalanan bisnis,
                                liburan keluarga, maupun momen istimewa bersama orang terdekat.</p>
                            <h5>Fasilitas Kamar :</h5>
                            <ul>
                                <li>Tempat tidur King Size atau Twin Bed</li>
                                <li>Kamar mandi pribadi dengan bathtub dan shower</li>
                                <li>Fasilitas pembuat kopi dan teh</li>
                                <li>Akses Wi-Fi gratis</li>
                                <li>Akses kolam renang dan pusat kebugaran</li>
                                <li>TV LED 32 inci</li>
                                <li>Layanan kebersihan kamar</li>
                            </ul>
                            <hr class="my-4">
                            <h5>Detail Kamar :</h5>
                            <div class="row ruang">
                                <div class="col-3">
                                    <div class="card">
                                        <div class="card-header text-center">
                                            <i class="icon-wallet"></i> X001
                                        </div>
                                        <div class="card-body text-center p-2 fw-bold bg-secondary">
                                            <span style="font-size: 12px;">Available</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 gambar">
                            <div class="row">
                                <div class="col-6 mb-2">
                                    <img src="/images/fasilitas/coffee.jpg" class="img-thumbnail" alt=""
                                        style="height: 180px; width: 100%; object-fit: cover">
                                </div>
                                <div class="col-6 mb-2">
                                    <img src="/images/fasilitas/shower.jpg" class="img-thumbnail" alt=""
                                        style="height: 180px; width: 100%; object-fit: cover">
                                </div>
                                <div class="col-6 mb-2">
                                    <img src="/images/fasilitas/sofa.jpg" class="img-thumbnail" alt=""
                                        style="height: 180px; width: 100%; object-fit: cover">
                                </div>
                                <div class="col-6 mb-2">
                                    <img src="/images/fasilitas/led.jpg" class="img-thumbnail" alt=""
                                        style="height: 180px; width: 100%; object-fit: cover">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    @if(auth('admin')->user()->level == 'admin')
                    <button class="btn btn-success me-3 tombolTambah" data-bs-toggle="modal" data-bs-target="#ruangModal">
                        <i class="icon-layers"></i> Tambah Ruang
                    </button>
                    <a href="" class="btn btn-primary me-3 pilihTombol">
                        <i class="icon-plus"></i> Tambah Fasilitas
                    </a>
                    @endif
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="icon-close"></i>
                        Close</button>
                </div>
            </div>
        </div>
    </div>
    {{-- End of Detail Modal --}}


    <!-- Ruang Modal -->
    <div class="modal fade" id="ruangModal" tabindex="-1" aria-labelledby="ruangModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="ruangModalLabel">Tambah Ruang Kamar</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="/ruang" method="POST">
                    <div class="modal-body">
                        @csrf
                        <input type="hidden" name="kamar_id" value="" id="kamar_id">
                        <h5 class="mb-3">Tambahkan Nomor Ruang Untuk Tipe Kamar <span class="tipeKamar">Test</span></h5>
                        <div class="form-group" id="input-container">
                            <div class="row mb-2 input-row">
                                <div class="col-9">
                                    <input type="text" name="nomor[]" class="form-control" required>
                                </div>
                                <div class="col-3">
                                    <button type="button" class="btn btn-success btn-sm add-item">
                                        <i class="icon-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Tambahkan</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $('.tombolDetail').on('click', function(e) {
            const id = $(this).data('id');
            const detail = $('#exampleModal .modal-body .detail ul');
            const gambar = $('#exampleModal .modal-body .gambar .row');
            const ruang = $('#exampleModal .modal-body .detail .ruang');
            detail.html('');
            ruang.html('');
            gambar.html('');
            $.ajax({
                url: 'http://127.0.0.1:8000/getKamarById',
                data: {
                    id: id
                },
                method: 'post',
                dataType: 'json',
                success: function(data) {
                    // console.info(data);
                    const fasilitas = data.detailfasilitas;
                    const detailRuang = data.detailkamar;

                    fasilitas.forEach(function(item, index) {
                        detail.append('<li>' + item.fasilitas.keterangan + '</li>');
                        console.info(item);

                        gambar.append(`
                            <div class="col-6 mb-2">
                                <a @if(auth('admin')->user()->level == 'admin') href="/kamar/hapusfasilitas/` + item.id + `" onclick="return confirm('Yakin Fasilitas Kamar ini akan dihapus?')" @endif>
                                    <img src="/storage/fasilitas/` + item.fasilitas.photo + `" class="img-thumbnail image" alt="" >
                                    @if(auth('admin')->user()->level == 'admin')
                                    <div class="middle">
                                        <img src="/images/tras.png" alt="">
                                    </div>
                                    @endif
                                </a>
                            </div>
                        `);
                    });

                    // console.info(fasilitas);
                    // console.info(detailRuang);

                    detailRuang.forEach(function(item, index) {
                        let status = 'Available'
                        let warna = 'bg-success'
                        if (item.status == 'aktif') {
                            status = 'Used'
                            warna = 'bg-danger'
                        }
                        ruang.append(`
                                <div class="col-3">
                                    <div class="card mt-2">
                                        <a @if(auth('admin')->user()->level == 'admin') href="/ruang/delete/` + item.id + `" onclick="return confirm('Yakin Ruang Kamar ini akan dihapus?')" @endif class="text-decoration-none text-black">
                                            <div class="card-header text-center fw-bold text-light ` + warna + `">
                                                <i class="icon-wallet"></i> ` + item.nomor + `
                                            </div>
                                            <div class="card-body text-center p-2 bg-secondary">
                                                <span style="font-size: 13px;  font-weight: bold;" >` + status + `</span>
                                            </div>
                                            @if(auth('admin')->user()->level == 'admin')
                                            <div class="middle">
                                                <img src="/images/tras.png" alt="" class="img-thumbnail border-0">
                                            </div>
                                            @endif
                                        </a>
                                    </div>
                                </div>
                            `);
                    });


                    $('#exampleModalLabel').html(data.tipe + ' Room Detail');
                    $('#exampleModal .modal-body .col-6 p').html(data.detail);
                    $('#exampleModal .modal-footer .pilihTombol').attr('href',
                        '/fasilitaskamar/pilih/' + data.id);

                    // Menambahkan Kamar Id kedalam ruang modal
                    $('#ruangModal #kamar_id').val(data.id);
                    $('#ruangModal .tipeKamar').html(data.tipe);
                }
            });
        });

        $('#ruangModal').on('click', '.add-item', function() {
            const newItem = `
                <div class="row mb-2 input-row">
                    <div class="col-9">
                        <input type="text" name="nomor[]" id="" class="form-control" required>
                    </div>
                    <div class="col-3">
                        <button type="button" class="btn btn-success btn-sm add-item">
                            <i class="icon-plus"></i>
                        </button>
                        <button type="button" class="btn btn-danger btn-sm remove-item">
                            <i class="icon-minus"></i>
                        </button>
                    </div>
                </div>
            `;
            $('#input-container').append(newItem);
        });

        $('#ruangModal').on('click', '.remove-item', function() {
            $(this).closest('.input-row').remove();
        });
    </script>
@endsection

