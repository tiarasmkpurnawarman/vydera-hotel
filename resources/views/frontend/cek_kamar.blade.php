@extends('layouts.frontend')

@section('isi')
    <section id="cekkamar">
        <h1 class="text-center my-5">CEK KETERSEDIAAN KAMAR</h1>
        <P class="lead text-center">Berikut adalah kamar yang tersedia untuk periode {{ $tgl_datang }} Sampai {{ $tgl_pulang }}</P>
        @foreach ($kamar as $item)
            <div class="row align-items-center p-3 my-5 justify-content-center" {{ $jmlKamar [$item->id] < 1 ? "hidden" : ""}}>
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
                    <form action="/pemesanan" method="post">
                        @csrf
                        <input type="hidden" name="kamar_id" value="{{ $item->id }}">
                        <input type="hidden" name="jml_tamu" value="{{ $jml_tamu }}">
                        <input type="hidden" name="jml_kamar" value="{{ $jml_kamar }}">
                        <input type="hidden" name="tgl_datang" value="{{ $tgl_datang }}">
                        <input type="hidden" name="tgl_pulang" value="{{ $tgl_pulang }}">
                        <button type="submit" class="btn btn-warning btn-lg rounded-0 shadow-md">PESAN SEKARANG</button>
                    </form>
                </div>
            </div>
        @endforeach
    </section>
@endsection