<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class UserLoginController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Login Pelanggan',
            'active' => 'loginuser',
        ];

        return view('frontend.login',$data);
    }

    public function registrasi()
    {
        $data = [
            'title' => 'Registrasi Pelanggan',
            'active' => 'registrasi'
        ];
        return view('frontend.registrasi', $data);
    }

    public function prosesRegister(Request $request)
    {
        $validateData = $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:pelanggan,email',
            'no_hp' => 'required',
            'password' => 'required',
            'password1' => 'required|same:password',
        ],[
            'nama' => 'Nama Lengkap Harus Di isi !!',
            'email.required' => 'Alamat Email Harus Di isi !!',
            'email.unique' => 'Alamat Email Sudah Terdaftar !!',
            'no_hp' => 'Nomor Hp Harus Diisi !!',
            'password.required' => 'Password Harus Di isi !!',
            'password1.required' => 'Password Konfirmasi Harus Di isi !!',
            'password1.same' => 'Password dan Password Konfirmasi Tidak Sama !!',

        ]);

        $validateData['password'] = bcrypt($request->password);

        Pelanggan::create($validateData);
        return redirect('/loginuser')->with('info', 'Registrasi Berhasil, Silahkan Login Dengan Akun Yang Telah Dibuat !!');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ],[
            'email.required' => 'Email Harus Diisi !!',
            'email.email' => 'Penulisan Email Harus Benar (ex: example@mail.com) !!',
            'password' => 'Password harus diisi !!',
        ]);

        if (Auth::guard('web')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('home'));
        }

        return back()->with('info', 'Username atau password Anda salah!');
    }

    public function profil()
    {
        $data = [
            'title' => 'Profil Saya',
            'active' => 'profil',
            'pelanggan' => Auth::guard('web')->user()
        ];

        return view('frontend.profil', $data);
    }

    public function updateProfil(Request $request)
    {
        $id = Auth::guard('web')->id();

        $validateData = $request->validate([
            'nama' => 'required|max:100',
            'email' => 'required|email|unique:pelanggan,email,' . $id,
            'no_hp' => 'required|digits_between:9,15'
        ], [
            'nama.required' => 'Nama lengkap harus diisi!',
            'nama.max' => 'Nama maksimal 100 karakter!',
            'email.required' => 'Email harus diisi!',
            'email.email' => 'Format email tidak sesuai!',
            'email.unique' => 'Email sudah digunakan!',
            'no_hp.required' => 'Nomor HP harus diisi!',
            'no_hp.digits_between' => 'Nomor HP harus terdiri dari 9 sampai 15 angka!'
        ]);

        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update($validateData);

        return redirect('/profil')->with('info', 'Profil berhasil diperbarui!');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        return redirect()->route('home');
    }
}
