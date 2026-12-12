<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Data Pelanggan ',
            'page' => 'Data Pelanggan Cristal Hotel',
            'pelanggan' => Pelanggan::all(),
        ];

        return view('pelanggan.index',$data);
    }

    public function destroy(Pelanggan $pelanggan)
    {
        try {
            $pelanggan->delete();
            return redirect('/pelanggan')->with('info', 'Data pelanggan Berhasil Dihapus');
        } catch (\Throwable $e) {
            return redirect('/pelanggan')->with('error', 'Data pelanggan Gagal Dihapus Karena Sedang Melakukan Reservasi');
        }
    }
}
