<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Kamar;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use App\Models\FasilitasHotel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class FrontendController extends Controller
{
    public function home()
    {
        
        $data = [
            'title' => 'Beranda',
            'active' => 'home',
            'kamar' => Kamar::all(),
            'fasilitas' => FasilitasHotel::all(),

        ];
        return view('frontend.home', $data);
    }

    public function kamar()
    {
        $data = [
            'title' => 'Halaman Kamar',
            'active' => 'kamar',
            'kamar' => Kamar::all(),
        ];
        return view('frontend.kamar', $data);
    }

    public function fasilitas()
    {
        $data = [
            'title' => 'Halaman Fasilitas',
            'active' => 'fasilitas',
            'fasilitas' => FasilitasHotel::all(),
        ];
        return view('frontend.fasilitas', $data);
    }

    public function getFasilitashById(Request $request)
    {
        $fasilitashotel = FasilitasHotel::find($request->id);
        return $fasilitashotel->toJson();
    }

    public function kontak()
    {

        $data = [
            'title' => 'Kontak Kami',
            'active' => 'kontak',
        ];
        return view('frontend.kontak', $data);
    }

    public function cekKamar(Request $request)
    {
        $request->validate([
            'tgl_datang' => 'required|date|after_or_equal:today',
            'tgl_pulang' => 'required|date|after:tgl_datang',
            'jml_tamu' => 'required|integer|min:1|gte:jml_kamar',
            'jml_kamar' => 'required|integer|min:1',
        ], [
            'tgl_datang.required' => 'Tanggal datang harus diisi!',
            'tgl_datang.after_or_equal' => 'Tanggal datang tidak boleh sebelum hari ini!',
            'tgl_pulang.required' => 'Tanggal pulang harus diisi!',
            'tgl_pulang.after' => 'Tanggal pulang harus setelah tanggal datang!',
            'jml_tamu.required' => 'Jumlah tamu harus diisi!',
            'jml_tamu.integer' => 'Jumlah tamu harus berupa bilangan bulat!',
            'jml_tamu.min' => 'Jumlah tamu minimal 1 orang!',
            'jml_tamu.gte' => 'Jumlah tamu tidak boleh kurang dari jumlah kamar!',
            'jml_kamar.required' => 'Jumlah kamar harus diisi!',
            'jml_kamar.integer' => 'Jumlah kamar harus berupa bilangan bulat!',
            'jml_kamar.min' => 'Jumlah kamar minimal 1 kamar!',
        ]);

        $tglDatang = $request->tgl_datang;
        $tglPulang = $request->tgl_pulang;
        $jmlPesan = $request->jml_kamar;
        $jmlTamu = $request->jml_tamu;

        $kamar = Kamar::with('reservasi')->get();
        $jmlKamar = [];

        foreach ($kamar as $kmr) {
            $sisaKamar = $kmr->jumlah;
            $tanggal = Carbon::parse($tglDatang);
            while ($tanggal->lt(Carbon::parse($tglPulang))) {
                $terpakai = 0;
                $tgl = $tanggal->format('Y-m-d');

                foreach ($kmr->reservasi as $reservasi) {
                    if ($reservasi->tgl_datang <= $tgl && $reservasi->tgl_pulang > $tgl) {
                        if ($reservasi->status == 'dipesan' || $reservasi->status == 'dibayar' || $reservasi->status == 'checkin') {
                            $terpakai += $reservasi->jml_kamar;
                        }
                    }
                }

                $tersedia = $kmr->jumlah - $terpakai;
                if ($tersedia < $sisaKamar) {
                    $sisaKamar = $tersedia;
                }
                $tanggal->addDay();
            }
            
            $jmlKamar[$kmr->id] = max(0, $sisaKamar);
        }

        $data = [
            'title' => 'Kamar Yang Tersedia',
            'active' => 'home',
            'kamar' => $kamar,
            'jmlKamar' => $jmlKamar,
            'tgl_datang' => $tglDatang,
            'tgl_pulang' => $tglPulang,
            'jml_kamar' => $jmlPesan,
            'jml_tamu' => $jmlTamu,
        ];
        return view('frontend.cek_kamar', $data);
    }

    public function reservasi(Request $request)
    {
        $kamar = Kamar::find($request->kamar_id);

        //Cek Harga Kamar
        $harga = $kamar->harga;

        //Cek Berapa Lama Tamu Menginap

        $tglDatang = $request->tgl_datang;
        $tglPulang = $request->tgl_pulang;

        $datang = Carbon::parse($tglDatang);
        $pulang = Carbon::parse($tglPulang);
        $jmlHari = (int) $datang->diffInDays($pulang);


        //Hitung Total Bayar
        $total_bayar = $harga * $jmlHari * $request->jml_kamar;

        // Tentukan Tanggal atau Waktu Reservasi dan Expired
        $reservasi = Carbon::now();
        $expired = $reservasi->addHours(1);

        // Dapatkan Kode
        $kodeKamar = sprintf('%02d', $kamar->id);
        $kodeTanggal = strtotime($reservasi);

        $kode = "resv". Auth::user()->id . '-' . $kodeTanggal . '-' . $kodeKamar;
 
        $jmlKamar = $request->jml_kamar;
        $jmlTamu = $request->jml_tamu;

        $data = [
            'title' => 'Reservasi Hotel',
            'active' => 'reservasi',
            'kamar' => $kamar,
            'kode' => $kode,
            'total_bayar' => $total_bayar,
            'tgl_reservasi' => $reservasi,
            'tgl_expired' => $expired,
            'tgl_datang' => $tglDatang,
            'tgl_pulang' => $tglPulang,
            'jml_kamar' => $jmlKamar,
            'jml_tamu' => $jmlTamu,
        ];
        return view('frontend.reservasi', $data);
    }

    public function konfirmasi(Request $request)
    {
        $request->validate([
            'kamar_id' => 'required|integer|exists:kamar,id',
            'kode' => 'required|string|max:100',
            'tgl_datang' => 'required|date|after_or_equal:today',
            'tgl_pulang' => 'required|date|after:tgl_datang',
            'jml_kamar' => 'required|integer|min:1',
            'jml_tamu' => 'required|integer|min:1|gte:jml_kamar',
        ]);

        return DB::transaction(function () use ($request) {
            $kamar = Kamar::lockForUpdate()->findOrFail($request->kamar_id);

            if (Reservasi::where('kode', $request->kode)->exists()) {
                return redirect('/getreservasi')->with('info', 'Pesanan sudah tercatat!');
            }

            $tglDatang = $request->tgl_datang;
            $tglPulang = $request->tgl_pulang;
            $tanggal = Carbon::parse($tglDatang);
            $pulang = Carbon::parse($tglPulang);

            //Cek kembali ketersediaan kamar
            while ($tanggal->lt($pulang)) {
                $terpakai = Reservasi::where('kamar_id', $kamar->id)
                    ->where('tgl_datang', '<=', $tanggal->format('Y-m-d'))
                    ->where('tgl_pulang', '>', $tanggal->format('Y-m-d'))
                    ->whereIn('status', ['dipesan', 'dibayar', 'checkin'])
                    ->sum('jml_kamar');

                $tersedia = $kamar->jumlah - $terpakai;

                if ($tersedia < $request->jml_kamar) {
                    return redirect('/')->withErrors([
                        'kamar' => 'Maaf, jumlah kamar tidak mencukupi. Silakan pilih tanggal lain!'
                    ]);
                }

                $tanggal->addDay();
            }

            //Hitung total pembayaran
            $datang = Carbon::parse($tglDatang);
            $jmlHari = (int) $datang->diffInDays($pulang);
            $total_bayar = $kamar->harga * $jmlHari * $request->jml_kamar;

            $data = [
                'pelanggan_id' => Auth::user()->id,
                'kamar_id' => $kamar->id,
                'kode' => $request->kode,
                'tgl_reservasi' => Carbon::now(),
                'tgl_expired' => Carbon::now()->addHours(12),
                'tgl_datang' => $tglDatang,
                'tgl_pulang' => $tglPulang,
                'jml_kamar' => $request->jml_kamar,
                'jml_tamu' => $request->jml_tamu,
                'total_bayar' => $total_bayar,
                'status' => 'dipesan',
            ];

            Reservasi::create($data);
            return redirect()->route('home')->with('info', 'Reservasi hotel berhasil dibuat. Silakan cek reservasi Anda untuk melakukan pembayaran!');
        });
    }

    public function getReservasi(){

        $reservasi = Reservasi::where('pelanggan_id', Auth::user()->id)->get();
        $data = [
            'title' => 'Riwayat Reservasi',
            'active' => 'reservasi',
            'reservasi' => $reservasi,
        ];
        return view('frontend.riwayat_reservasi', $data);
    }

    public function bayarReservasi(Reservasi $reservasi)
    {
        if ($reservasi->pelanggan_id != Auth::user()->id) {
            abort(403);
        }

        if ($reservasi->status != 'dipesan') {
            return redirect('/getreservasi');
        }

        $data = [
            'title' => 'Konfirmasi Pembayaran',
            'active' => 'pembayaran',
            'reservasi' => $reservasi,
        ];

        return view('frontend.bayar_reservasi', $data);
    }

    public function konfirmasiBayar(Request $request)
    {
        $reservasi = Reservasi::findOrFail($request->id);

        if ($reservasi->pelanggan_id != Auth::user()->id) {
            abort(403);
        }

        if ($reservasi->status != 'dipesan') {
            return redirect('/getreservasi');
        }

        $request->validate([
            'bukti' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'bukti.required' => 'Bukti pembayaran harus diupload!',
            'bukti.image' => 'Bukti pembayaran harus berupa gambar!',
            'bukti.mimes' => 'Format gambar harus JPG, JPEG, PNG atau WEBP!',
            'bukti.max' => 'Ukuran gambar maksimal 2 MB!',
        ]);

        $namaFile = $request->file('bukti')->hashName();
        $upload = $request->file('bukti')->storeAs('bukti', $namaFile);

        if (!$upload) {
            return back()->withErrors([
                'bukti' => 'Bukti pembayaran gagal diupload!'
            ]);
        }

        $data = [
            'bukti' => $namaFile,
            'status' => 'dibayar'
        ];

        $reservasi->update($data);
        return redirect('/getreservasi')->with('info', 'Bukti pembayaran berhasil diupload!');
    }

    public function cetakInvoice(Reservasi $reservasi)
    {
        if ($reservasi->pelanggan_id != Auth::user()->id) {
            abort(403);
        }

        if ($reservasi->status != 'dibayar' && $reservasi->status != 'checkin' && $reservasi->status != 'selesai') {
            return redirect('/getreservasi');
        }

        $data = [
            'title' => 'Invoice Reservasi',
            'active' => 'pembayaran',
            'reservasi' => $reservasi,
        ];

        return view('frontend.cetak_invoice', $data);
    }
}

