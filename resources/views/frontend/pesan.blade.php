@extends('layouts.frontend')

@section('isi')
<section class="py-5" style="background-color: #f7f7f7; min-height: 70vh;">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="fw-bold">PESAN SAYA</h2>
            <p class="text-muted">Riwayat percakapan Anda dengan Vydera Hotel</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-9">
                @if(session('info'))
                    <div class="alert alert-success">
                        {{ session('info') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif
                <div class="d-flex justify-content-end mb-4">
                    <a href="/kontak#kontak" class="btn text-white rounded-0 px-4 py-2"
                        style="background-color: #e6820f;">
                        <i class="fas fa-plus me-2"></i> Pesan Baru
                    </a>
                </div>
                @forelse($daftarPesan as $item)
                <div class="card border-0 shadow-sm mb-4" id="pesan-{{ $item->id }}">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0">
                                <i class="fas fa-user me-2" style="color: #e6820f;"></i>
                                {{ $item->nama }}
                            </h5>
                            @if($item->balasan && !$item->dibaca)
                                <span class="badge bg-danger rounded-pill px-3 py-2">
                                    Balasan Baru
                                </span>
                            @elseif(!$item->balasan || $item->chatTerakhir?->pengirim == 'pelanggan')
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2">
                                    Menunggu Balasan
                                </span>
                            @else
                                <span class="badge bg-success rounded-pill px-3 py-2">
                                    Sudah Dibalas
                                </span>
                            @endif
                        </div>
                        <small class="text-muted">
                            {{ $item->created_at->format('d-m-Y H:i') }}
                        </small>
                        <p class="mt-3" style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $item->pesan }}</p>
                        <hr>
                        @if($item->balasan)
                            @if(!$item->dibaca)
                                <form action="/pesansaya/{{ $item->id }}/baca" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn text-white rounded-0 px-4 py-2"
                                        style="background-color: #e6820f;">
                                        <i class="fas fa-envelope-open me-2"></i>
                                        Baca Balasan
                                    </button>
                                </form>
                            @else
                                <div class="p-4 mb-3 rounded-2"
                                    style="background-color: #fff5e9; border-left: 4px solid #e6820f;">
                                    <h6 class="fw-bold">
                                        <i class="fas fa-hotel me-2" style="color: #e6820f;"></i>
                                        Vydera Hotel
                                    </h6>
                                    <small class="text-muted">
                                        {{ $item->dibalas_pada?->format('d-m-Y H:i') }}
                                    </small>
                                    <p class="mt-3 mb-0" style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $item->balasan }}</p>
                                </div>
                                @foreach($item->chats as $chat)
                                    @if($chat->pengirim == 'admin')
                                        <div class="p-4 mb-3 rounded-2"
                                            style="background-color: #fff5e9; border-left: 4px solid #e6820f;">
                                            <h6 class="fw-bold">
                                                <i class="fas fa-hotel me-2" style="color: #e6820f;"></i>
                                                Vydera Hotel
                                            </h6>
                                            <small class="text-muted">
                                                {{ $chat->created_at->format('d-m-Y H:i') }}
                                            </small>
                                            <p class="mt-3 mb-0" style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $chat->isi }}</p>
                                        </div>
                                    @else
                                        <div class="p-4 mb-3 rounded-2"
                                            style="background-color: #f5f5f5; border-left: 4px solid #222;">
                                            <h6 class="fw-bold">
                                                <i class="fas fa-user me-2"></i>
                                                {{ $item->nama }}
                                            </h6>
                                            <small class="text-muted">
                                                {{ $chat->created_at->format('d-m-Y H:i') }}
                                            </small>
                                            <p class="mt-3 mb-0" style="white-space: pre-wrap; overflow-wrap: anywhere;">{{ $chat->isi }}</p>
                                        </div>
                                    @endif
                                @endforeach
                                <hr>
                                <form action="/pesansaya/{{ $item->id }}/balas" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <textarea name="isi" rows="3"
                                            class="form-control rounded-0 p-3"
                                            placeholder="Tuliskan balasan Anda..."
                                            maxlength="2000" required></textarea>
                                    </div>
                                    <div class="text-end">
                                        <button type="submit" class="btn text-white rounded-0 px-4 py-2"
                                            style="background-color: #e6820f;">
                                            <i class="fas fa-paper-plane me-2"></i>
                                            Kirim Balasan
                                        </button>
                                    </div>
                                </form>
                            @endif
                        @else
                            <p class="text-muted mb-0">
                                <i class="fas fa-clock me-2"></i>
                                Pesan Anda sedang menunggu balasan dari admin.
                            </p>
                        @endif
                    </div>
                </div>
                @empty
                <div class="card border-0 shadow-sm text-center p-5">
                    <i class="fas fa-envelope-open fs-1 mb-4" style="color: #e6820f;"></i>
                    <h5>Belum Ada Pesan</h5>
                    <p class="text-muted">
                        Anda belum memiliki riwayat percakapan dengan Vydera Hotel.
                    </p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection