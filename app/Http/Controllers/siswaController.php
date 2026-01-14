<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\siswa;
class siswaController extends Controller
{
    public function index()
    {
        $siswa = siswa::all();
        return view("siswa.siswa", compact("siswa"));
    }

    public function create()
    {
        return view('siswa.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => "required | min:5",
            'email' => "required | email | unique:table_pendaftaran",
            'telp' => 'required | numeric'
        ]);

        siswa::create([
            'nama' => $request->nama,
            'email'=> $request->email,
            'no_telp' => $request->telp
        ]);

        return redirect()->route('siswa.siswa')->with("berhasil ditambahkan!");
    }

    public function show(string $id)
    {
        $siswa = siswa::findOrFail($id);
        return view('siswa.siswa', compact('siswa'));
    }

    public function edit(string $id)
    {
        $siswa = siswa::findOrFail($id);
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, string $id)
    {
        $siswa = siswa::findOrFail($id);
        $siswa->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'no_telp' => $request->telp
        ]);

        return redirect()->route('siswa')->with('data berhasil diubah!');
    }

    public function destroy(string $id)
    {
        //
    }
}
