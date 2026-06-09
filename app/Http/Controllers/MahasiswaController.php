<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    // =========================================================================
    // 1. TEKNIK RAW SQL
    // =========================================================================
    
    public function indexRaw()
    {
        // Membaca tabel 'mahasiswa'
        $mahasiswa = DB::select("SELECT * FROM mahasiswa ORDER BY id DESC");
        $teknik = "Raw SQL";
        
        return view('mahasiswa', compact('mahasiswa', 'teknik'));
    }

    public function storeRaw(Request $request)
    {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'program_studi' => 'required',
        ]);

        // Insert ke tabel 'mahasiswa' tanpa timestamps agar lebih aman dari error
        DB::insert("INSERT INTO mahasiswa (nim, nama, program_studi) VALUES (?, ?, ?)", [
            $request->nim,
            $request->nama,
            $request->program_studi
        ]);

        return redirect()->route('mahasiswa.raw.index')->with('success', 'Data berhasil disimpan (Raw SQL)!');
    }

    public function destroyRaw($id)
    {
        // Hapus dari tabel 'mahasiswa'
        DB::delete("DELETE FROM mahasiswa WHERE id = ?", [$id]);

        return redirect()->route('mahasiswa.raw.index')->with('success', 'Data berhasil dihapus (Raw SQL)!');
    }

    // =========================================================================
    // 2. TEKNIK QUERY BUILDER
    // =========================================================================

    public function indexQb()
    {
        // Membaca tabel 'mahasiswa' via Query Builder (Baris yang sebelumnya error)
        $mahasiswa = DB::table('mahasiswa')->orderBy('id', 'desc')->get();
        $teknik = "Query Builder";

        return view('mahasiswa', compact('mahasiswa', 'teknik'));
    }

    public function storeQb(Request $request)
    {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'program_studi' => 'required',
        ]);

        // Insert via Query Builder
        DB::table('mahasiswa')->insert([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'program_studi' => $request->program_studi,
        ]);

        return redirect()->route('mahasiswa.qb.index')->with('success', 'Data berhasil disimpan (Query Builder)!');
    }

    public function destroyQb($id)
    {
        // Hapus via Query Builder
        DB::table('mahasiswa')->where('id', $id)->delete();

        return redirect()->route('mahasiswa.qb.index')->with('success', 'Data berhasil dihapus (Query Builder)!');
    }
}