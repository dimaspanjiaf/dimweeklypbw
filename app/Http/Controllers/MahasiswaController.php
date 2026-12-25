<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MahasiswaController extends Controller
{
    // Menampilkan data mahasiswa dan fitur pencarian
    public function index(Request $request)
    {
        $search = $request->input('search');

        $datas = Mahasiswa::when($search, function ($query, $search) {
            return $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nohp', 'like', "%{$search}%");
            });
        })->latest()->paginate(5)->withQueryString();

        return view('mahasiswa', compact('datas', 'search'));
    }

    // Menampilkan halaman tambah mahasiswa
    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    // Menambahkan data mahasiswa
    public function insertmahasiswa(Request $request)
    {
        $input = $request->except('foto');

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('images'), $filename);
            $input['foto'] = $filename;
        }

        Mahasiswa::create($input);

        return redirect()->route('mahasiswa')
            ->with('success', 'Data Berhasil Ditambahkan');
    }

    // Menampilkan detail mahasiswa
    public function getmahasiswa($id)
    {
        $data = Mahasiswa::findOrFail($id);

        return view('tampilmahasiswa', compact('data'));
    }

    // Mengedit data mahasiswa
    public function editmahasiswa(Request $request, $id)
    {
        $data = Mahasiswa::findOrFail($id);

        $input = $request->except('foto');

        if ($request->hasFile('foto')) {

            if ($data->foto && File::exists(public_path('images/' . $data->foto))) {
                File::delete(public_path('images/' . $data->foto));
            }

            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('images'), $filename);
            $input['foto'] = $filename;
        }

        $data->update($input);

        return redirect()->route('mahasiswa')
            ->with('success', 'Data Berhasil Diupdate');
    }

    // Menghapus data mahasiswa
    public function deletedata($id)
    {
        $data = Mahasiswa::findOrFail($id);

        // Menghapus foto mahasiswa jika tersedia
        if ($data->foto && File::exists(public_path('images/' . $data->foto))) {
            File::delete(public_path('images/' . $data->foto));
        }

        $data->delete();

        return redirect()->route('mahasiswa')
            ->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}
