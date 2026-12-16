<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public static function index()
    {
        $datas = Mahasiswa::all();
        return view('mahasiswa', compact('datas'));
    }
    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
        
    }

    public function insertmahasiswa(Request $request)
  
    {
        Mahasiswa::create($request->all());
        return redirect()->route('mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function getmahasiswa($id)
    {
        $data = Mahasiswa::findOrFail($id);
        return view('tampilmahasiswa', compact('data'));
    }

    public function editmahasiswa(Request $request, $id)
    {
        $data = Mahasiswa::findOrFail($id);
        $data->update($request->all());
        return redirect()->route('mahasiswa')->with('success', 'Data mahasiswa berhasil diupdate!');
    }

    public function deletedata($id)
    {
        $data = Mahasiswa::findOrFail($id);
        $data->delete();
        return redirect()->route('mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus!');
    }
  
}

