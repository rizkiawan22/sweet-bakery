<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ================= PORTAL ADMIN =================
    public function showAdminLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
            'is_admin' => 'accepted',
        ], [
            'is_admin.accepted' => 'Anda harus mencentang konfirmasi otoritas admin resmi.',
        ]);

        if (Auth::guard('admin')->attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    public function adminLogout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    // ================= PORTAL PELANGGAN =================
    public function showRegister()
    {
        return view('customer.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:100',
            'no_hp'          => 'required|digits_between:10,15',
            'email'          => 'required|email|max:100|unique:pelanggan,email',
            'password'       => 'required|string|min:8',
        ], [
            'email.unique' => 'Email sudah terdaftar atau format masukan tidak valid.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        Pelanggan::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'no_hp'          => $request->no_hp,
            'email'          => $request->email,
            'password'       => Hash::make($request->password),
        ]);

        return redirect()->route('customer.login')
            ->with('success', 'Registrasi berhasil! Silakan masuk menggunakan akun Anda.');
    }

    public function showCustomerLogin()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('home');
        }
        return view('customer.login');
    }

    public function customerLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('web')->attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
        ])->onlyInput('email');
    }

    public function customerLogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customer.login')->with('success', 'Anda telah berhasil keluar.');
    }

    public function showForgotPassword()
    {
        return view('customer.forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email'                 => 'required|email|exists:pelanggan,email',
            'no_hp'                 => 'required|string',
            'password'              => 'required|string|min:8|confirmed',
        ], [
            'email.exists'          => 'Email tersebut belum terdaftar sebagai akun pelanggan.',
            'password.min'          => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed'    => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $pelanggan = Pelanggan::where('email', $request->email)
            ->where('no_hp', $request->no_hp)
            ->first();

        if (!$pelanggan) {
            return back()->withInput()->withErrors([
                'no_hp' => 'Kombinasi email dan nomor handphone tidak cocok dengan data akun.',
            ]);
        }

        $pelanggan->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('customer.login')
            ->with('success', 'Kata sandi berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.');
    }

    public function showProfile()
    {
        $pelanggan = Auth::guard('web')->user();
        return view('customer.profile', compact('pelanggan'));
    }

    public function updateAddress(Request $request)
    {
        $request->validate([
            'no_hp'             => 'required|digits_between:10,15',
            'alamat_pengiriman' => 'required|string',
            'kota_kabupaten'    => 'nullable|string|max:100',
            'provinsi'          => 'nullable|string|max:50',
            'kode_pos'          => 'nullable|string|max:10',
        ]);

        /** @var \App\Models\Pelanggan $pelanggan */
        $pelanggan = Auth::guard('web')->user();
        $pelanggan->update([
            'no_hp'             => $request->no_hp,
            'alamat_pengiriman' => $request->alamat_pengiriman,
            'kota_kabupaten'    => $request->kota_kabupaten,
            'provinsi'          => $request->provinsi,
            'kode_pos'          => $request->kode_pos,
        ]);

        return back()->with('success', 'Alamat pengiriman berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:8|confirmed',
        ], [
            'password.min'       => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        /** @var \App\Models\Pelanggan $pelanggan */
        $pelanggan = Auth::guard('web')->user();

        if (!Hash::check($request->current_password, $pelanggan->password)) {
            return back()->withErrors([
                'current_password' => 'Kata sandi saat ini tidak sesuai.',
            ]);
        }

        $pelanggan->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Kata sandi akun berhasil diubah.');
    }
    
}