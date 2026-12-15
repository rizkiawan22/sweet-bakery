<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $admins = Admin::orderBy('id_admin', 'asc')->get();
        return view('admin.admins', compact('admins'));
    }

    public function store(Request $request)
    {
        if (Admin::count() >= 5) {
            return back()->with('error', 'Kapasitas maksimal akun admin (5 akun) sudah tercapai.');
        }

        $request->validate([
            'nama_admin' => 'required|string|max:100',
            'email'      => 'required|email|max:100|unique:admin,email',
            'no_hp'      => 'required|string|max:15',
            'password'   => 'required|string|min:8',
        ]);

        Admin::create([
            'nama_admin' => $request->nama_admin,
            'email'      => $request->email,
            'no_hp'      => $request->no_hp,
            'password'   => Hash::make($request->password),
        ]);

        return back()->with('success', 'Akun admin baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $request->validate([
            'nama_admin' => 'required|string|max:100',
            'email'      => 'required|email|max:100|unique:admin,email,' . $admin->id_admin . ',id_admin',
            'no_hp'      => 'required|string|max:15',
            'password'   => 'nullable|string|min:8',
        ]);

        $data = [
            'nama_admin' => $request->nama_admin,
            'email'      => $request->email,
            'no_hp'      => $request->no_hp,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return back()->with('success', 'Data akun admin berhasil diperbarui.');
    }

    public function destroy($id)
    {
        if (Auth::guard('admin')->id() == $id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun admin yang sedang digunakan login.');
        }

        $admin = Admin::findOrFail($id);
        $admin->delete();

        return back()->with('success', 'Akun admin berhasil dihapus.');
    }
}