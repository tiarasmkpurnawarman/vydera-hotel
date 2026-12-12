@extends('layouts.backend')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card rounded-5">
                <div class="card-body">
                    <h5>Data Fasilitas Hotel</h5>

                    @if(session('info'))
                    <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                        {{ session('info') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif
                    
                    @if(session('error'))
                    <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <hr>

                    @if(auth('admin')->user()->level == 'admin')
                    <a href="/fasilitashotel/create" class="btn btn-primary mb-3 rounded-5">
                        <i class="icon-plus"></i> Tambah Data Fasilitas Hotel
                    </a>
                    @endif

                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th class="bg-dark py-3 text-light">No</th>
                                <th class="bg-dark py-3 text-light">Nama</th>
                                <th class="bg-dark py-3 text-light">Keterangan</th>
                                <th class="bg-dark py-3 text-light">Status</th>
                                <th class="bg-dark py-3 text-light">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($fasilitashotel as $key => $fasilitas)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $fasilitas->nama_fasilitas }}</td>
                                    <td class="text-wrap">{{ $fasilitas->keterangan }}</td>
                                    <td>
                                        <a href="/fasilitashotel/aktif/{{ $fasilitas->id }}" class="badge @if ($fasilitas->status == 'aktif')
                                            bg-success text-white w-100 text-decoration-none disabled @else bg-warning text-dark text-decoration-none 
                                            @endif" @if(auth('admin')->user()->level == 'admin') onclick="return confirm('Ubah status Keaktifan?')" @endif> {{ $fasilitas->status }}
                                            </a>
                                    </td>
                                    <td>
                                        <button type="button" href="#" class="btn btn-primary btn-sm tampilPhoto rounded-5" data-bs-toggle="modal" data-bs-target="#exampleModal" data-id="{{ $fasilitas->id }}">
                                            <i class="icon-eye"></i> Lihat Photo
                                        </button>
                                        @if(auth('admin')->user()->level == 'admin')
                                        <a href="/fasilitashotel/edit/{{ $fasilitas->id }}" class="btn btn-sm btn-info rounded-5">
                                            <i class="icon-pencil"></i> Edit
                                        </a>
                                        <a href="/fasilitashotel/delete/{{ $fasilitas->id }}" class="btn btn-sm btn-danger rounded-5" onclick="return confirm('Yakin data ini akan dihapus?')">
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

     {{-- Lihat Photo Modal --}}
     <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Photo {{ $fasilitas->nama_fasilitas }}</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <img src="{{ asset('storage/fasilitas_hotel/' . $fasilitas->photo ) }}" class="img-thumbnail" alt="" style=" width: 100%; object-fit: cover">
                        <p></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger " data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $('.tampilPhoto').on('click', function(event){
            const id = $(this).data('id');
            $.ajax({
                url: 'http://127.0.0.1:8000/getFasilitasHotel',
                data: {id: id},
                method: 'post',
                dataType: 'json',
                success: function(data){
                    $ ('#exampleModalLabel').html(data.nama_fasilitas);
                    $ ('#exampleModal .modal-body img').attr('src','storage/fasilitas_hotel/' + data.photo);
                    console.info(data);
                }
            });
        });
    </script>
@endsection