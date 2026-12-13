<?php

namespace App\Http\Controllers;

use App\Models\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesanController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Pesan Masuk',
            'pesan' => Pesan::with(['chats', 'chatTerakhir'])
                ->latest('updated_at')->get()
        ];

        return view('pesan.index', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'pesan' => 'required|string|max:2000'
        ]);

        $pelanggan = auth('web')->user();

        Pesan::create([
            'pelanggan_id' => $pelanggan->id,
            'nama' => $pelanggan->nama,
            'email' => $pelanggan->email,
            'pesan' => $request->pesan
        ]);

        return redirect('/pesansaya')->with('info', 'Pesan berhasil dikirim.');
    }

    public function balas(Request $request, Pesan $pesan)
    {
        $request->validate([
            'balasan' => 'required|string|max:2000'
        ]);

        if (!$pesan->pelanggan_id) {
            return back()->with('error', 'Pesan belum terhubung dengan akun pelanggan.');
        }

        DB::transaction(function () use ($pesan, $request) {
            $pesan = Pesan::lockForUpdate()->findOrFail($pesan->id);

            if ($pesan->balasan === null) {
                $pesan->update([
                    'balasan' => $request->balasan,
                    'dibalas_pada' => now(),
                    'dibaca' => false
                ]);
            } else {
                $pesan->chats()->create([
                    'pengirim' => 'admin',
                    'isi' => $request->balasan
                ]);

                $pesan->dibaca = false;
                $pesan->touch();
            }
        });

        return redirect('/pesan')->with('info', 'Balasan berhasil dikirim.');
    }

    public function pesanSaya()
    {
        $data = [
            'title' => 'Pesan Saya',
            'active' => 'pesan',
            'daftarPesan' => Pesan::with(['chats', 'chatTerakhir'])
                ->where('pelanggan_id', auth('web')->id())
                ->latest('updated_at')->get()
        ];

        return view('frontend.pesan', $data);
    }

    public function balasPelanggan(Request $request, Pesan $pesan)
    {
        abort_unless($pesan->pelanggan_id == auth('web')->id(), 404);

        $request->validate([
            'isi' => 'required|string|max:2000'
        ]);

        DB::transaction(function () use ($pesan, $request) {
            $pesan = Pesan::where('pelanggan_id', auth('web')->id())
                ->lockForUpdate()->findOrFail($pesan->id);

            abort_unless($pesan->balasan !== null, 403);

            $pesan->chats()->create([
                'pengirim' => 'pelanggan',
                'isi' => $request->isi
            ]);

            $pesan->touch();
        });

        return redirect('/pesansaya#pesan-' . $pesan->id)
            ->with('info', 'Balasan berhasil dikirim.');
    }

    public function baca(Pesan $pesan)
    {
        abort_unless(
            $pesan->pelanggan_id == auth('web')->id() &&
                $pesan->balasan !== null,
            404
        );

        $pesan->timestamps = false;
        $pesan->update(['dibaca' => true]);

        return redirect('/pesansaya#pesan-' . $pesan->id);
    }

    public function destroy(Pesan $pesan)
    {
        $pesan->delete();

        return redirect('/pesan')->with('info', 'Percakapan berhasil dihapus.');
    }
}
