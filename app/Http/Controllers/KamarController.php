<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\DetailKamar;
use Illuminate\Http\Request;
use App\Models\DetailFasilitas;
use App\Models\DetailReservasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class KamarController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Data Kamar',
            'page' => 'kamar',
            'rooms' => Kamar::all()
        ];

        return view('kamar.index', $data);
    }

    public function getKamarById(Request $request)
    {
        $id = $request->id;
        $kamar = Kamar::findOrFail($id);
        $detail = $kamar->detailfasilitas;
        $ruang = $kamar->detailkamar;

        foreach ($detail as $det) {
            $fasilitas = $det->fasilitas;
        }

        return $kamar->toJson();
    }

    public function tambahRuang(Request $request)
    {
        $request->validate([
            'nomor' => 'required|array|min:1',
            'nomor.*' => 'required|distinct|unique:detail_kamar,nomor',
        ], [
            'nomor.required' => 'Nomor kamar harus diisi!',
            'nomor.*.required' => 'Nomor kamar harus diisi!',
            'nomor.*.distinct' => 'Nomor kamar tidak boleh sama!',
            'nomor.*.unique' => 'Nomor kamar sudah ada di dalam database!'
        ]);

        $jmlRuang = count($request->nomor);
        $kamar = Kamar::findOrFail($request->kamar_id);
        $jmlKamar = $kamar->jumlah;

        $kamar->update(['jumlah' => $jmlKamar + $jmlRuang]);

        for ($i = 0; $i < $jmlRuang; $i++) {
            DetailKamar::create([
                'kamar_id' => $request->kamar_id,
                'nomor' => $request->nomor[$i],
                'status' => 'nonaktif',
            ]);
        }

        $tipeKamar = $kamar->tipe;

        return redirect('/kamar')->with('info', 'Ruang untuk tipe kamar ' . $tipeKamar . ' berhasil ditambahkan sejumlah ' . $jmlRuang . ' ruang!');
    }

    public function hapusFasilitas($id)
    {
        $fasilitas = DetailFasilitas::findOrFail($id);
        $fasilitas->delete();

        return redirect('/kamar')->with('info', 'Fasilitas berhasil dihapus dari kamar!');
    }

    public function deleteRuang(DetailKamar $detail_kamar)
    {
        $tipeKamar = $detail_kamar->kamar->tipe;
        $id = $detail_kamar->id;

        if ($detail_kamar->status == 'aktif') {
            return redirect('/kamar')->with('info', 'Ruang kamar untuk tipe kamar ' . $tipeKamar . ' gagal dihapus karena sedang digunakan!');
        }

        if (DetailReservasi::where('detail_kamar_id', $id)->exists()) {
            return redirect('/kamar')->with('error', 'Ruang kamar memiliki riwayat reservasi!');
        }

        $kamar = Kamar::findOrFail($detail_kamar->kamar_id);
        $detail_kamar->delete();
        $jmlKamar = $kamar->jumlah;

        $kamar->update(['jumlah' => $jmlKamar - 1]);

        return redirect('/kamar')->with('info', 'Ruang kamar untuk tipe kamar ' . $tipeKamar . ' berhasil dihapus!');
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Data Kamar',
            'page' => 'kamar',
        ];

        return view('kamar.tambah', $data);
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'tipe' => 'required',
            'harga' => 'required|integer|min:1',
            'detail' => 'required',
            'photoUpload' => 'nullable|image|file|max:1024',
        ], [
            'tipe.required' => 'Tipe kamar harus diisi!',
            'harga.required' => 'Harga kamar harus diisi!',
            'harga.integer' => 'Harga kamar harus berupa angka!',
            'detail.required' => 'Detail kamar harus diisi!',
            'photoUpload.image' => 'File yang diupload harus berupa gambar!',
            'photoUpload.max' => 'Ukuran gambar tidak boleh lebih dari 1 MB!',
        ]);

        unset($validatedData['photoUpload']);

        $validatedData['photo'] = 'tambah_kamar.png';
        $validatedData['jumlah'] = 0;

        if ($request->hasFile('photoUpload')) {
            $file = $request->file('photoUpload');
            $name = $file->hashName();
            $path = $file->storeAs('kamar', $name, 'public');

            if (!$path) {
                return back()->withInput()->withErrors([
                    'photoUpload' => 'Foto gagal disimpan!'
                ]);
            }

            $validatedData['photo'] = $name;
        }

        Kamar::create($validatedData);

        return redirect('/kamar')->with('info', 'Data kamar berhasil ditambahkan!');
    }

    public function edit(Kamar $kamar)
    {
        $data = [
            'title' => 'Edit Data Kamar',
            'page' => 'kamar',
            'kamar' => $kamar,
        ];

        return view('kamar.update', $data);
    }

    public function update(Request $request): RedirectResponse
    {
        $id = $request->id;
        $kamar = Kamar::findOrFail($id);
        $fotoLama = $kamar->photo;

        $validatedData = $request->validate([
            'tipe' => 'required',
            'harga' => 'required|integer|min:1',
            'detail' => 'required',
            'photoUpload' => 'nullable|image|file|max:1024',
        ], [
            'tipe.required' => 'Tipe kamar harus diisi!',
            'harga.required' => 'Harga kamar harus diisi!',
            'harga.integer' => 'Harga kamar harus berupa angka!',
            'detail.required' => 'Detail kamar harus diisi!',
            'photoUpload.image' => 'File yang diupload harus berupa gambar!',
            'photoUpload.max' => 'Ukuran gambar tidak boleh lebih dari 1 MB!',
        ]);

        unset($validatedData['photoUpload']);

        if ($request->hasFile('photoUpload')) {
            $file = $request->file('photoUpload');
            $name = $file->hashName();
            $path = $file->storeAs('kamar', $name, 'public');

            if (!$path) {
                return back()->withInput()->withErrors([
                    'photoUpload' => 'Foto gagal disimpan!'
                ]);
            }

            $validatedData['photo'] = $name;
        }

        $kamar->update($validatedData);

        if (isset($validatedData['photo']) && $fotoLama != $kamar->photo) {
            $this->hapusFoto($fotoLama);
        }

        return redirect('/kamar')->with('info', 'Data kamar berhasil diperbarui!');
    }

    public function destroy(Kamar $kamar)
    {
        try {
            $fotoLama = $kamar->photo;
            $kamar->delete();
            $this->hapusFoto($fotoLama);

            return redirect('/kamar')->with('info', 'Data kamar berhasil dihapus!');
        } catch (\Throwable $e) {
            return redirect('/kamar')->with('error', 'Data kamar gagal dihapus karena masih digunakan!');
        }
    }

    private function hapusFoto($nama)
    {
        if (!$nama || basename($nama) !== $nama || $nama == 'tambah_kamar.png') {
            return;
        }

        $path = 'kamar/' . $nama;

        if (Storage::disk('public')->exists($path) && !Kamar::where('photo', $nama)->exists()) {
            Storage::disk('public')->delete($path);
        }
    }
}
