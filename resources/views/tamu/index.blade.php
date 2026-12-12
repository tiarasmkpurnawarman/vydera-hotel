@extends('layouts.backend')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card rounded-5">
                <div class="card-body">
                    <h5>Data Tamu Hotel Hebat</h5>

                    @if(session('info'))
                    <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                        {{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <hr>
                    <a href="/tamu/create" class="btn btn-primary mb-3 rounded-5">
                        <i class="icon-plus"></i> Tambah Tamu
                    </a>
                    <table id="example" class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th class="bg-dark py-3 text-light">No</th>
                                <th class="bg-dark py-3 text-light">No Identitas</th>
                                <th class="bg-dark py-3 text-light">Jenis Identitas</th>
                                <th class="bg-dark py-3 text-light">Nama Tamu</th>
                                <th class="bg-dark py-3 text-light">No Hp</th>
                                <th class="bg-dark py-3 text-light">Jenis Kelamin</th>
                                <th class="bg-dark py-3 text-light">Alamat</th>
                                <th class="bg-dark py-3 text-light">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tamu as $key => $tamu)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $tamu->no_identitas }}</td>
                                    <td class="text-uppercase">{{ $tamu->jenis_identitas }}</td>
                                    <td>{{ $tamu->nama_tamu }}</td>
                                    <td>{{ $tamu->no_hp }}</td>
                                    <td >{{ $tamu->jk == 'l' ? 'Laki-laki' : 'Perempuan' }}</td>
                                    <td>{{ $tamu->alamat }}</td>
                                    <td>
                                        <a href="/tamu/edit/{{ $tamu->id }}" class="btn btn-sm btn-info rounded-5">
                                            <i class="icon-pencil"></i> Edit
                                        </a>
                                        <a href="/tamu/delete/{{ $tamu->id }}" class="btn btn-sm btn-danger rounded-5" onclick="return confirm('Yakin data ini akan dihapus?')">
                                            <i class="icon-trash"></i> Hapus
                                        </a>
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