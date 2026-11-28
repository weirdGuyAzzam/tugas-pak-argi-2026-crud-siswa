<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Exports\SiswaExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource
     *
     * menampilkan daftar seluruh siswa
     */
    public function index()
    {
        $siswas = Siswa::latest()->paginate(10);

        return view('siswa.index', compact('siswas'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * menampilkan formulir tambah siswa
     */
    public function create()
    {
        return view('siswa.create');
    }
    /**
     * Store a newly created resource in storage.
     *
     * menyimpan data siswa baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|unique:siswas,nisn',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'kelas' => 'required',
            'alamat' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if($request->hasFile('foto')) {
            $image = $request->file('foto');
            $image->storeAs('foto_siswa/', $image->hashName());
            $data['foto'] = $image->hashName();
        }

        Siswa::create($data);
        return redirect()->route('siswa.index')->with('success','Data siswa berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     *
     * Menampilkan detail siswa (Opsional jika dibutuhkan)
     */
    public function show(Siswa $siswa)
    {
        return view('siswa.show', compact($siswa));
    }

    /**
     * Show the form for editing the specified resource.
     *
     *  Menampilkan formulir edit data siswa
     */
    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    /**
     * Update the specified resource in storage.
     *
     *  Perbarui data siswa di database
     */
    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nisn' =>'required|unique:siswas,nisn,' . $siswa->id,
            'nama' =>'required',
            'jenis_kelamin' =>'required',
            'kelas' =>'required',
            'alamat'=>'required',
            'foto'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
             $image = $request->file('foto');
             $image->storeAs('foto_siswa', $image->hashName());

             // Hapus foto lama jika ada
             if ($siswa->foto) {
                 Storage::delete('foto_siswa/' . $siswa->foto);
             }
             $data['foto'] = $image->hashName();
         }

        $siswa->update($data);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * Menghapus data siswa dari database
     */
    public function destroy(Siswa $siswa)
    {
        if ($siswa->foto) {
               Storage::delete('foto_siswa/' . $siswa->foto);
           }

        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }

    // Export Data ke Excel
    public function exportExcel()
    {
        return Excel::download(new SiswaExport, 'data_siswa.xlsx');
    }

    // Export Data ke PDF
    public function exportPdf()
    {
        $siswas = Siswa::all();
        $pdf = Pdf::loadView('siswa.pdf', compact('siswas'));
        return $pdf->download('data_siswa.pdf');
    }

}
