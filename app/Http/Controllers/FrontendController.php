<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Kamar;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use App\Models\FasilitasHotel;
use Illuminate\Support\Facades\Auth;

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
            $tglDatang = $request->tgl_datang;
            $tglPulang = $request->tgl_pulang;
            $jmlPesan = $request->jml_kamar;
            $jmlTamu = $request->jml_tamu;

            $kamar = Kamar::with('reservasi')->get(); //eager loading relationship ORM

            //cek kamar yang dipergunakan dalam reservasi (kamar yang di booking dengan waktu yang sama)
            $kamar_filter = $kamar->filter(function ($kamar) use ($tglDatang, $tglPulang){
                return $kamar->reservasi->contains(function ($reservasi) use ($tglDatang, $tglPulang) {
                    return $reservasi->tgl_datang <= $tglPulang && $reservasi->tgl_pulang > $tglDatang;
                });
            });

            
            // dd($kamar_filter);
            
            $jmlKamar = [];
            foreach($kamar as $kmr){
                $jmlKamar[$kmr->id] = $kmr->jumlah; 
                foreach($kamar_filter as $kf){
                    $jmlKamarReservasi = $kf->reservasi()->sum('jml_kamar');
                    if($kmr->id == $kf->id){
                        $jmlKamar[$kmr->id] -= $jmlKamarReservasi;
                    }
                }
            }

            // dd($jmlKamar);


            $data = [
                'title' => 'Kamar Yang Tersedia',
                'active' => 'home',
                'kamar' => Kamar::all(),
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
        $jmlHari = $pulang->diff($datang)->day;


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
        $data = [
            'pelanggan_id' => $request->pelanggan_id,
            'kamar_id' => $request->kamar_id,
            'kode' => $request->kode,
            'tgl_reservasi' => Carbon::now(),
            'tgl_expired' =>  Carbon::now()->addHours(12),
            'tgl_datang' => $request->tgl_datang,
            'tgl_pulang' => $request->tgl_pulang,
            'jml_kamar' => $request->jml_kamar,
            'jml_tamu' => $request->jml_tamu,
            'total_bayar' => $request->total_bayar,
            'status' => 'dipesan',
        ];

        Reservasi::create($data);
        return redirect()->route('home')->with('info','Reservasi hotel berasil dibuat, cek reservasi anda untuk segera melakukan pembayaran!');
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
        $data = [
            'title' => 'Konfirmasi Pembayaran',
            'active' => 'pembayaran',
            'reservasi' => $reservasi,
        ];
        return view('frontend.bayar_reservasi', $data);
    }

    public function konfirmasiBayar(Request $request)
    {
        $reservasi = Reservasi::find($request->id);
        $namaFile = $request->file('bukti')->hashName();
        $request->file('bukti')->storeAs('bukti',$namaFile);
        $data = [
            'bukti' => $namaFile,
            'status' => 'dibayar'
        ];

        $reservasi->update($data);
        return redirect('/getreservasi')->with('info','Pesanan berhasil dibayar!!');
    }

    public function cetakInvoice(Reservasi $reservasi)
    {
        $data = [
            'title' => 'Konfirmasi Pembayaran',
            'active' => 'pembayaran',
            'reservasi' => $reservasi,
        ];
        return view('frontend.cetak_invoice', $data);
    }
}
