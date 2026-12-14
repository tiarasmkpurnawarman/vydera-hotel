@extends('layouts.frontend')

@section('isi')
    <section id="cekkamar">
        <h1 class="text-center my-5">CEK KETERSEDIAAN KAMAR</h1>
        <p class="lead text-center">Berikut adalah ketersediaan kamar untuk periode {{ $tgl_datang }} sampai {{ $tgl_pulang }}</p>
        @foreach ($kamar as $item)
            <div class="row align-items-center p-3 my-5 justify-content-center">
                <div class="col-4">
                    <img src="/storage/kamar/{{ $item->photo }}" alt="" class="w-100 img-thumbnail">
                </div>
                <div class="col-4">
                    <h3 style="color: #b85c00;">{{ $item->tipe }}</h3>
                    <p>Harga Per Malam : Rp. {{ number_format($item->harga,2,',','.') }}</p>
                    <p>Jumlah Tersedia : {{ $jmlKamar[$item->id] }}</p>
                    <ul>
                        @foreach ($item->detailfasilitas as $fas)
                            <li>{{ $fas->fasilitas->nama }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-2">
                    @if ($jmlKamar[$item->id] == 0)
                        <button class="btn btn-danger btn-lg rounded-0" disabled>KAMAR PENUH</button>
                    @elseif ($jmlKamar[$item->id] < $jml_kamar)
                        <button class="btn btn-secondary btn-lg rounded-0" disabled>STOK TIDAK MENCUKUPI</button>
                    @else
                        <form action="/pemesanan" method="post">
                            @csrf
                            <input type="hidden" name="kamar_id" value="{{ $item->id }}">
                            <input type="hidden" name="jml_tamu" value="{{ $jml_tamu }}">
                            <input type="hidden" name="jml_kamar" value="{{ $jml_kamar }}">
                            <input type="hidden" name="tgl_datang" value="{{ $tgl_datang }}">
                            <input type="hidden" name="tgl_pulang" value="{{ $tgl_pulang }}">
                            <button type="submit" class="btn btn-warning btn-lg rounded-0 shadow-md">PESAN SEKARANG</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </section>
@endsection