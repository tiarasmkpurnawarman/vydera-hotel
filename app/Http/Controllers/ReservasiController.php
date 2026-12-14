<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Tamu;
use App\Models\Reservasi;
use App\Models\DetailKamar;
use Illuminate\Http\Request;
use App\Models\DetailReservasi;

class ReservasiController extends Controller
{
    public function index()
    {
        $data = [
            'title'=> 'Data Reservasi Hotel',
            'page' => 'reservasi',
            'reservasi' => Reservasi::all(),
        ];
        
        return view('reservasi.index',$data);
    }

    public function checkin(Reservasi $reservasi)
    {
        $kamar = DetailKamar::where('kamar_id', $reservasi->kamar_id)
            ->where('status', 'nonaktif')->get();
        $tamu = Tamu::where('status', 'nonaktif')->get();

        $data = [
            'title'=> 'Proses Registrasi Checkin',
            'page' => 'checkin',
            'reservasi' => $reservasi,
            'kamar' => $kamar,
            'tamu' => $tamu,
        ];
        
        return view('reservasi.checkin',$data);
    }

    public function prosesCheckin(Request $request)
    {
        $reservasi = Reservasi::findOrFail($request->reservasi_id);
        $detail = $request->detail_kamar_id;

        if ($reservasi->status != 'dibayar') {
            return redirect('/reservasi')->with('info', 'Reservasi belum dapat diproses!');
        }

        if (!$detail) {
            return redirect()->back()->with('info', 'Pilih kamar terlebih dahulu!');
        }

        if (count($detail) != $reservasi->jml_kamar) {
            return redirect()->back()->with('info', 'Jumlah kamar harus sesuai dengan pesanan!');
        }

        $tersedia = DetailKamar::where('kamar_id', $reservasi->kamar_id)
            ->where('status', 'nonaktif')
            ->whereIn('id', $detail)->count();

        if ($tersedia != count($detail)) {
            return redirect()->back()->with('info', 'Kamar sudah digunakan atau tidak tersedia!');
        }

        $daftarTamu = [];

        foreach ($detail as $id) {
            if (empty($request->tamu[$id])) {
                return redirect()->back()->with('info', 'Pilih tamu untuk setiap kamar!');
            }

            foreach ($request->tamu[$id] as $item) {
                if (in_array($item, $daftarTamu)) {
                    return redirect()->back()->with('info', 'Tamu tidak boleh dipilih lebih dari satu kali!');
                }
                $daftarTamu[] = $item;
            }
        }

        if (count($daftarTamu) != $reservasi->jml_tamu) {
            return redirect()->back()->with('info', 'Jumlah tamu harus sesuai dengan pesanan!');
        }

        $jumlahTamu = Tamu::whereIn('id', $daftarTamu)
            ->where('status', 'nonaktif')->count();

        if ($jumlahTamu != count($daftarTamu)) {
            return redirect()->back()->with('info', 'Tamu tidak tersedia atau sedang menginap!');
        }

        $jmlDetail = count($detail);
        for ($i = 0; $i < $jmlDetail; $i++) {
            $tamu = $request->tamu[$detail[$i]];
            $strTamu = implode(',', $tamu);
            $data = [
                'reservasi_id' => $request->reservasi_id,
                'detail_kamar_id' => $detail[$i],
                'tgl_checkin' => Carbon::now(),
                'tamu' => $strTamu,
                'status' => 'checkin'
            ];

            DetailReservasi::create($data);

            //Ubah status kamar menjadi aktif
            $kamar = DetailKamar::where('id', $detail[$i])->first();
            $kamar->update(['status' => 'aktif']);

            foreach ($tamu as $item) {
                $dataTamu = Tamu::where('id', $item)->first();
                $dataTamu->update(['status' => 'aktif']);
            }
        }

        //Ubah status reservasi menjadi checkin
        $reservasi->update(['status' => 'checkin']);
        return redirect('/reservasi')->with('info', 'Proses checkin berhasil dikonfirmasi!');
    }

    public function checkout(Reservasi $reservasi)
    {
        if ($reservasi->status != 'checkin') {
            return redirect('/reservasi')->with('info', 'Tamu belum melakukan checkin!');
        }

        // mendapatkan detail reservasi dan merubah status dan tanggal checkout
        $detail = DetailReservasi::where('reservasi_id', $reservasi->id)->get();
        $tamu = "";
        foreach ($detail as $det) {
            $det->update([
                'status' => 'checkout',
                'tgl_checkout' => Carbon::now()
            ]);

            // Merubah status di detail kamar
            $kamarId = $det->detailkamar->id;
            $detailKamar = DetailKamar::where('id', $kamarId)->first();
            $detailKamar->update(['status' => 'nonaktif']);

            // mendapatkan tamu pada setiap detail reservasi
            $tamu .= $det->tamu;
            $tamu .= ",";
        }
        $tamu = rtrim($tamu, ",");
        $tamu = explode(',', $tamu);
        $dataTamu = Tamu::whereIn('id', $tamu)->get();

        // Merubah status tamu ke nonaktif kerena sudah checkout
        foreach ($dataTamu as $data) {
            $data->update(['status' => 'nonaktif']);
        }

        // Mengupdate status di reservasi menjadi selesai
        $reservasi->update(['status' => 'selesai']);
        return redirect('/reservasi')->with('info', 'Proses checkout berhasil dikonfirmasi!');
    }

    public function laporan(Request $request)
    {
        $tglAwal = $request->tglAwal;
        $tglAkhir = $request->tglAkhir;

        $reservasi = Reservasi::all();
        if ($tglAwal) {
            $reservasi = Reservasi::whereBetween('tgl_datang', [$tglAwal, $tglAkhir])->get();
        }

        $data = [
            'title' => 'Laporan Reservasi',
            'page' => 'laporan',
            'reservasi' => $reservasi,
            'tglAwal' => $tglAwal,
            'tglAkhir' => $tglAkhir,
        ];

        return view('reservasi.laporan', $data);
    }
}
