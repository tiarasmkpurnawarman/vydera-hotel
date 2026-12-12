<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class TamuController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Data Tamu ',
            'page' => 'Data Tamu Hotel Hebat',
            'tamu' => Tamu::all(),
        ];

        return view('tamu.index',$data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Data Tamu',
            'page' => 'Tambah Data Tamu',
        ];

        return view('tamu.create',$data);
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'no_identitas' => 'required|unique:tamu,no_identitas',
            'jenis_identitas' => 'required',
            'nama_tamu' => 'required',
            'no_hp' => 'required|unique:tamu,no_hp',
            'jk' => 'required',
            'alamat' => 'required',
        ],[
            'no_identitas.required' => 'Nomor Identitas Harus diisi!',
            'no_identitas.unique' => 'Nomor Identitas Ini Sudah Terdaftar!',
            'jenis_identitas' => 'Jenis Identitas Harus diisi!',
            'nama_tamu' => 'Harap Isi Nama Tamu!',
            'no_hp.required' => 'Nomor HP harus diisi!',
            'no_hp.unique' => 'Nomor HP sudah ada di dalam database!',
            'jk' => 'Jenis Kelamin Harus Di Pilih !!',
            'alamat' => 'Alamat Harus Di isi  !!',
        ]);

        $validatedData['status'] = 'nonaktif';

        Tamu::create($validatedData);
        return redirect('/tamu')->with('info', 'Data Tamu berhasil ditambahkan ke dalam database!');
    }

    public function edit(Tamu $tamu)
    {
        $data = [
            'title' => 'Edit Data Tamu Hotel',
            'page' => 'Edit Data Tamu Hotel',
            'tamu' => $tamu,
        ];

        return view('tamu.edit',$data);
    }

    public function update(Request $request): RedirectResponse
    {
        $id = $request->id;
        $validatedData = $request->validate([
            'no_identitas' => 'required|unique:tamu,no_identitas,' .$id,
            'jenis_identitas'=> 'required',
            'nama_tamu'=> 'required',
            'no_hp' => 'required|unique:tamu,no_hp,' .$id,
            'jk'=> 'required',
            'alamat'=> 'required',
        ],[
            'no_identitas.require'=> 'No Identitas Harus Di Isi !!',
            'no_identitas.unique'=> 'No Identitas sudah ada didalam database !!',
            'jenis_identitas'=> 'Jenis Identitas Harus Di Isi !!',
            'nama_tamu'=> 'Nama Tamu Harus Di Isi !!',
            'no_hp.required'=> 'No Hp Harus Di Isi !!',
            'no_hp.unique'=> 'No Hp sudah ada didalam database !!',
            'jk'=> 'Jenis kelamin harus diisi !!',
            'alamat'=> 'Alamat harus diisi !!',
        ]);

       $fasilitas = Tamu::find($id);
       $fasilitas->update($validatedData);

        return redirect('/tamu')->with('info','Data Tamu Hotel berhasil diupdate !!');
    }

    public function destroy(Tamu $tamu): RedirectResponse
    {
        $tamu->delete();
        return redirect('/tamu')->with('info','Data Tamu berhasil dihapus !!');
    }
}
