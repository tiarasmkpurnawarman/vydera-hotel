@extends('layouts.backend')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card rounded-5">
                <div class="card-body">
                    <h5>Data Pelanggan Hotel</h5>

                    @if(session('info'))
                    <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                        {{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif
                    
                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <hr>

                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th class="bg-dark py-3 text-light">No</th>
                                <th class="bg-dark py-3 text-light">Nama</th>
                                <th class="bg-dark py-3 text-light">Email</th>
                                <th class="bg-dark py-3 text-light">Nomor Handphone</th>
                                @if(auth('admin')->user()->level == 'admin')
                                <th class="bg-dark py-3 text-light">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pelanggan as $key => $pelanggan)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td class="py-3">{{ $pelanggan->nama }}</td>
                                    <td class="py-3">{{ $pelanggan->email }}</td>
                                    <td class="py-3">{{ $pelanggan->no_hp }}</td>
                                    <td>
                                        @if(auth('admin')->user()->level == 'admin')
                                        <a href="/pelanggan/delete/{{ $pelanggan->id }}" class="btn btn-sm btn-danger rounded-5" onclick="return confirm('Yakin data ini akan dihapus?')">
                                            <i class="icon-trash"></i> Hapus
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
    </div>
@endsection