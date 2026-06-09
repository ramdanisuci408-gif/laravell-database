<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DosenController extends Controller
{
    // Menampilkan data dosen
    public function indexQB()
    {
        $dosen = DB::table('dosens')->get();

        return view('qb.index', compact('dosen'));
    }

    // Menyimpan data dosen
    public function storeQB(Request $request)
    {
        DB::table('dosens')->insert([
            'nidn' => $request->nidn,
            'nama' => $request->nama,
            'matakuliah' => $request->matakuliah,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect('/qb');
    }

    // Menampilkan form edit
    public function editQB($id)
    {
        $dosen = DB::table('dosens')
                    ->where('id', $id)
                    ->first();

        return view('qb.edit', compact('dosen'));
    }

    // Update data dosen
    public function updateQB(Request $request, $id)
    {
        DB::table('dosens')
            ->where('id', $id)
            ->update([
                'nidn' => $request->nidn,
                'nama' => $request->nama,
                'matakuliah' => $request->matakuliah,
                'updated_at' => now()
            ]);

        return redirect('/qb');
    }

    // Hapus data dosen
    public function deleteQB($id)
    {
        DB::table('dosens')
            ->where('id', $id)
            ->delete();

        return redirect('/qb');
    }
}