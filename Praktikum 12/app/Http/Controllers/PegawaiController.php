<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;

class PegawaiController extends Controller
{
    // Menampilkan seluruh data pegawai
    public function index()
    {
        $employees = Pegawai::all();

        return view('home', [
            'employees' => $employees
        ]);
    }

    // Menyimpan data pegawai baru
    public function create(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'posisi' => 'required|string|max:255',
            'gaji' => 'required|numeric|min:0'
        ]);

        Pegawai::create([
            'nama' => $request->nama,
            'posisi' => $request->posisi,
            'gaji' => $request->gaji
        ]);

        return redirect('/')
            ->with('success', 'Data pegawai berhasil ditambahkan!');
    }

    // Menampilkan halaman tambah pegawai
    public function createView()
    {
        return view('tambah');
    }
}
