@extends('layouts.backend')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card rounded-5">
            <div class="card-body">
                <h5>Pesan Masuk Vydera Hotel</h5>
                <hr>
                @if(session('info'))
                    <div class="alert alert-success">
                        {{ session('info') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif
                <div class="table-responsive">
                    <table class="table table-hover table-striped" id="tabelPesan">
                        <thead>
                            <tr>
                                <th class="bg-dark text-light py-3">No</th>
                                <th class="bg-dark text-light py-3">Nama</th>
                                <th class="bg-dark text-light py-3">Email</th>
                                <th class="bg-dark text-light py-3">Pesan Terakhir</th>
                                <th class="bg-dark text-light py-3">Tanggal</th>
                                <th class="bg-dark text-light py-3">Status</th>
                                <th class="bg-dark text-light py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pesan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ Str::limit($item->chatTerakhir?->isi ?? $item->balasan ?? $item->pesan, 30) }}</td>
                                <td>{{ $item->updated_at->format('d-m-Y H:i') }}</td>
                                <td>
                                    @if(!$item->pelanggan_id)
                                        <span class="badge bg-secondary rounded-pill">
                                            Pesan Lama
                                        </span>
                                    @elseif(!$item->balasan || $item->chatTerakhir?->pengirim == 'pelanggan')
                                        <span class="badge bg-warning text-dark rounded-pill">
                                            Belum Dibalas
                                        </span>
                                    @else
                                        <span class="badge bg-success rounded-pill">
                                            Sudah Dibalas
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <button class="btn btn-primary btn-sm rounded-pill text-white"
                                        data-bs-toggle="modal"
                                        data-bs-target="#chat{{ $item->id }}">
                                        <i class="icon-bubbles"></i> Chat
                                    </button>
                                    <form action="/pesan/{{ $item->id }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm rounded-pill text-white"
                                            onclick="return confirm('Hapus seluruh percakapan ini?')">
                                            <i class="icon-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@foreach($pesan as $item)
<div class="modal fade" id="chat{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4">
            <div class="modal-header">
                <h5 class="modal-title">{{ $item->nama }}</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="bg-light p-3 rounded-3 mb-3">
                    <strong>{{ $item->nama }}</strong>
                    <p class="mt-2 mb-1" style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $item->pesan }}</p>
                    <small class="text-muted">
                        {{ $item->created_at->format('d-m-Y H:i') }}
                    </small>
                </div>
                @if($item->balasan)
                    <div class="p-3 rounded-3 mb-3 ms-4" style="background-color: #dff7f7;">
                        <strong>Admin Vydera Hotel</strong>
                        <p class="mt-2 mb-1" style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $item->balasan }}</p>
                        <small class="text-muted">
                            {{ $item->dibalas_pada?->format('d-m-Y H:i') }}
                        </small>
                    </div>
                @endif
                @foreach($item->chats as $chat)
                    @if($chat->pengirim == 'admin')
                        <div class="p-3 rounded-3 mb-3 ms-4" style="background-color: #dff7f7;">
                            <strong>Admin Vydera Hotel</strong>
                            <p class="mt-2 mb-1" style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $chat->isi }}</p>
                            <small class="text-muted">
                                {{ $chat->created_at->format('d-m-Y H:i') }}
                            </small>
                        </div>
                    @else
                        <div class="bg-light p-3 rounded-3 mb-3 me-4">
                            <strong>{{ $item->nama }}</strong>
                            <p class="mt-2 mb-1" style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $chat->isi }}</p>
                            <small class="text-muted">
                                {{ $chat->created_at->format('d-m-Y H:i') }}
                            </small>
                        </div>
                    @endif
                @endforeach
                @if($item->balasan)
                    <small class="text-muted">
                        {{ $item->dibaca ? 'Balasan admin sudah dibaca' : 'Balasan admin belum dibaca' }}
                    </small>
                @endif
            </div>
            @if($item->pelanggan_id)
                <div class="modal-footer">
                    <form action="/pesan/{{ $item->id }}/balas" method="POST" class="w-100">
                        @csrf
                        @method('PUT')
                        <textarea name="balasan" rows="3"
                            class="form-control mb-3"
                            placeholder="Tuliskan balasan..."
                            maxlength="2000" required></textarea>
                        <div class="text-end">
                            <button type="button" class="btn btn-secondary rounded-pill"
                                data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-primary rounded-pill text-white">
                                <i class="icon-paper-plane"></i> Kirim
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endforeach
@endsection

@section('script')
<script>
    $(document).ready(function () {
        $('#tabelPesan').DataTable({
            order: [],
            language: {
                emptyTable: "Belum ada pesan masuk"
            }
        });
    });
</script>
@endsection