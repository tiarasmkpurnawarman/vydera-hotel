@extends('layouts.backend')

@section('content')
<div class="card p-4 rounded-5">
    @if(session('info'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <h5>Periode Transaksi</h5>
    <hr>
    <form action="/laporan">
        <div class="row mb-3 align-items-center">
            <label for="" class="col-form-label col-2">Periode</label>
            <div class="col-3">
                <input type="date" class="form-control rounded-5" name="tglAwal">
            </div>
            <div class="col-3">
                <input type="date" class="form-control rounded-5" name="tglAkhir">
            </div>
            <div class="col-2">
                <button class="btn btn-primary rounded-5">Tampilkan</button>
            </div>
        </div>
    </form>
    <hr class="my-3">

    @if($tglAwal != '')
    <h5 class="mb-3">
        Laporan Reservasi Vydera Hotel Periode
        <span class="text-danger fw-bold">
            {{ \Carbon\Carbon::parse($tglAwal)->isoFormat('DD MMMM YYYY') }}
            s.d
            {{ \Carbon\Carbon::parse($tglAkhir)->isoFormat('DD MMMM YYYY') }}
        </span>
    </h5>
    @else
        <h5 class="mb-3">Laporan Reservasi Vydera Hotel Seluruh Periode</h5>
    @endif

    <table id="tabelLaporan" class="table table-hover table-striped">
        <thead>
            <tr>
                <th class="bg-dark text-light py-3">No.</th>
                <th class="bg-dark text-light">No. Reservasi</th>
                <th class="bg-dark text-light">Nama Pelanggan</th>
                <th class="bg-dark text-light">Tipe Kamar</th>
                <th class="bg-dark text-light">Jumlah</th>
                <th class="bg-dark text-light">Tanggal Check-in</th>
                <th class="bg-dark text-light">Tanggal Check-out</th>
                <th class="bg-dark text-light">Jumlah Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reservasi as $key => $res)
            <tr>
                <td class="py-3 text-center">{{ $key + 1 }}</td>
                <td class="py-3">{{ $res->kode }}</td>
                <td class="py-3">{{ $res->pelanggan->nama }}</td>
                <td class="py-3">{{ $res->kamar->tipe }}</td>
                <td class="py-3 text-center">{{ $res->jml_kamar }}</td>
                <td class="py-3">{{ \Carbon\Carbon::parse($res->tgl_datang)->isoFormat('DD MMMM YYYY') }}</td>
                <td class="py-3">{{ \Carbon\Carbon::parse($res->tgl_pulang)->isoFormat('DD MMMM YYYY') }}</td>
                <td class="py-3 d-flex justify-content-between"><span>Rp.</span> {{
                    number_format($res->total_bayar,2,',','.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection


@section('script')
<script>
    new DataTable('#tabelLaporan', {
        info: false,
        layout: {
            topStart: {
                buttons: ['excel', 'pdf', 'csv', 'print']
            }
        }
    });
</script>
@endsection