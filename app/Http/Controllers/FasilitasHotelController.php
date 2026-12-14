<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FasilitasHotel;
use Illuminate\Http\RedirectResponse;

class FasilitasHotelController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Data Fasilitas Hotel',
            'page' => 'Fasilitas Hotel',
            'fasilitashotel' => FasilitasHotel::all()
        ];
        return view('fasilitas_hotel.index',$data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Data Fasilitas Hotel',
            'page' => 'Fasilitas Hotel',
        ];

        return view('fasilitas_hotel.tambah',$data);
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'nama_fasilitas'=> 'required',
            'keterangan'=> 'required',
            'photoUpload' => 'nullable|image|file|max:1024',
        ],[
            'nama_fasilitas'=> 'Nama Fasilitas Hotel Harus Di Isi !!',
            'keterangan'=> 'Keterangan Fasilitas Harus Di Isi !!',
            'photoUpload.image' => 'Yang diupload harus gambar!!',
            'photoUpload.max' => 'Ukuran gambar tidak boleh lebih dari 1MB!!',
        ]);

        //Nilai Default
        unset($validatedData['photoUpload']);
        $validatedData['photo'] = 'upload.png';
        $validatedData['status'] = 'nonaktif';

        if($request->file('photoUpload')){
            $file = $request->file('photoUpload');
            $name = $file->hashName();
            $file->storeAs('fasilitas_hotel', $name);
            $validatedData['photo'] = $name;

            // if($request->photoLama != null){
            //     unlink(public_path('storage/fasilitas_hotel/' . $request->photoLama));
            // }
       };
       FasilitasHotel::create($validatedData);
       return redirect('/fasilitashotel')->with('info','Data Fasilitas Hotel berhasil Ditambahkan !!');
    }

    public function edit(FasilitasHotel $fasilitas)
    {
        $data = [
            'title' => 'Edit Data Fasilitas Hotel',
            'page' => 'Fasilitas Hotel',
            'fasilitashotel' => $fasilitas,
        ];

        return view('fasilitas_hotel.edit',$data);
    }

    public function update(Request $request): RedirectResponse
    {
        $id = $request->id;
        $validatedData = $request->validate([
            'nama_fasilitas' => 'required',
            'keterangan' => 'required',
            'status'=> 'required',
            'photoUpload' => 'nullable|image|file|max:1024,',
        ],[
            'nama' => 'Nama Fasilitas Harus Di isi!!',
            'keterangan' => 'Keterangan Fasilitas Harus Di isi!!',
            'status'=> 'Status harus diisi !!',
            'photoUpload.image' => 'Yang diupload harus gambar!!',
            'photoUpload.max' => 'Ukuran gambar tidak boleh lebih dari 1MB!!',
        ]);

        unset($validatedData['photoUpload']);

        if($request->file('photoUpload')){
            $file = $request->file('photoUpload');
            $name = $file->getClientOriginalName();
            $file->storeAs('fasilitas_hotel', $name);
            $validatedData['photo'] = $name;
       };


       $fasilitashotel = FasilitasHotel::find($id);
       $fasilitashotel->update($validatedData);

        return redirect('/fasilitashotel')->with('info','Data Fasilitas hotel berhasil diupdate !!');
    }

    public function ubahStatus($id)
    {
        $fasilitashotel = FasilitasHotel::find($id);
        if($fasilitashotel->status == 'aktif'){
            $fasilitashotel->status= 'nonaktif';
            $fasilitashotel->save();
            return redirect('/fasilitashotel')->with('info','Status fasilitashotel Berhasil Diubah !');
        }else{
            $fasilitashotel->status= 'aktif';
            $fasilitashotel->save();
            return redirect('/fasilitashotel')->with('info','Status fasilitashotel Berhasil Diubah !');
        }
    }

    public function getFasilitasHotel(Request $request)
    {
        $fasilitashotel = FasilitasHotel::find($request->id);
        return $fasilitashotel->toJson();
    }

    public function destroy(FasilitasHotel $fasilitas)
    {
        if ($fasilitas->status == 'aktif') {
            return redirect('/fasilitashotel')->with('error', 'Fasilitas masih aktif, silakan nonaktifkan terlebih dahulu!');
        }

        try {
            $fasilitas->delete();
            $foto = public_path('storage/fasilitas_hotel/' . $fasilitas->photo);

            if ($fasilitas->photo != 'upload.png' && is_file($foto)) {
                unlink($foto);
            }

            return redirect('/fasilitashotel')->with('info', 'Data fasilitas hotel berhasil dihapus!');
        } catch (\Throwable $e) {
            return redirect('/fasilitashotel')->with('error', 'Data fasilitas hotel gagal dihapus!');
        }
    }
}
