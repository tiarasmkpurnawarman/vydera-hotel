@extends('layouts.backend')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card rounded-5">
            <div class="card-body">
                @if(session('info'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                <h3>Daftar Reservasi Hotel</h3>
                <hr class="my-4">
                <table id="example" class="table table-dark table-hover table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Reservasi</th>
                            <th>Pemesan</th>
                            <th>Tipe Kamar</th>
                            <th>Tamu</th>
                            <th>Jumlah</th>
                            <th>Tanggal Datang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reservasi as $key => $item)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $item->kode }}</td>
                            <td>{{ $item->pelanggan->nama }}</td>
                            <td>{{ $item->kamar->tipe }}</td>
                            <td>{{ $item->jml_tamu }}</td>
                            <td>{{ $item->jml_kamar }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tgl_datang)->subDays(1)->isoFormat('DD MMMM Y') }}</td>
                            <td>
                                @if($item->status == 'dibayar')
                                <a href="/reservasi/checkin/{{ $item->id }}" class="btn btn-primary btn-sm rounded-5 w-75"
                                    onclick="return confirm('Konfirmasikan proses checkin?')">
                                    <i class="icon-check"></i> Check-in
                                </a>
                                @elseif($item->status == 'checkin')
                                <a href="/reservasi/checkout/{{ $item->id }}" class="btn btn-danger btn-sm rounded-5 w-75"
                                    onclick="return confirm('Konfirmasikan proses checkout?')">
                                    <i class="icon-close"></i> Check-out
                                </a>
                                @elseif($item->status == 'selesai')
                                <button class="btn btn-secondary btn-sm rounded-5 w-75">
                                    <i class="icon-notebook"></i> Selesai
                                </button>
                                @else
                                <button class="btn btn-info btn-sm rounded-5 w-75">
                                    <i class="icon-speedometer"></i> Menunggu
                                </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
    new DataTable('#example', {
        info: false,
        layout: {
            topStart: {
                buttons: ['excel', 'pdf', 'csv', 'print']
            }
        }
    });
</script>
@endsection