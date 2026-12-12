@extends('layouts.frontend')

@section('isi')
    <section id="riwayat">
        <div class="container">
            <div class="row min-vh-100"> 
                <div class="col-12">
                    @if(session('info'))
                        <div class="alert alert-warning alert-dismissible fade show position-absolute py-4 text-center mt-2" role="alert" style="z-index:999; left:50%; transform:translateX(-50%)">
                            {{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <h1 class="mt-5">Riwayat Reservasi</h1>
                    <hr class="my-4">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th class="bg-dark py-3 text-light">No</th>
                                <th class="bg-dark py-3 text-light">Kode Reservasi</th>
                                <th class="bg-dark py-3 text-light">Tipe Kamar</th>
                                <th class="bg-dark py-3 text-light">Jumlah</th>
                                <th class="bg-dark py-3 text-light">Banyaknya Tamu</th>
                                <th class="bg-dark py-3 text-light">Tanggal Check-in</th>
                                <th class="bg-dark py-3 text-light">Tanggal Check-out</th>
                                <th class="bg-dark py-3 text-light">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reservasi as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->kode }}</td>
                                    <td>{{ $item->kamar->tipe }}</td>
                                    <td>{{ $item->jml_kamar }}</td>
                                    <td>{{ $item->jml_tamu }}</td>
                                    <td>{{ $item->tgl_datang }}</td>
                                    <td>{{ $item->tgl_pulang }}</td>
                                    <td>
                                        @if($item->status == 'dipesan')
                                            <a href="/bayarinvoice/{{ $item->id }}" class="btn btn-sm rounded-0">
                                                <i class="fas fa-stamp"></i> Bayar Invoice
                                            </a>
                                        @else
                                            <a href="/cetakinvoice/{{ $item->id }}" class="btn btn-sm rounded-0">
                                                <i class="fas fa-print"></i> Cetak invoice
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection