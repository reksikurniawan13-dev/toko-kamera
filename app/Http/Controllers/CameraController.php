<?php

namespace App\Http\Controllers;

use App\Models\Camera;
use Illuminate\Http\Request;

class CameraController extends Controller
{
    private function rules(): array
    {
        return [
            'nama' => 'required|max:255',
            'merk' => 'required|max:255',
            'jenis' => 'required|in:DSLR,Mirrorless,Kamera Saku,Action Cam',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable',
        ];
    }

    public function index()
    {
        $cameras = Camera::orderBy('merk')->orderBy('nama')->get();

        return view('cameras.index', compact('cameras'));
    }

    public function store(Request $request)
    {
        Camera::create($request->validate($this->rules()));

        return redirect()->route('cameras.index')->with('success', 'Kamera berhasil ditambahkan');
    }

    public function update(Request $request, Camera $camera)
    {
        $camera->update($request->validate($this->rules()));

        return redirect()->route('cameras.index')->with('success', 'Kamera berhasil diupdate');
    }

    public function destroy(Camera $camera)
    {
        // riwayat transaksi tidak boleh ikut hilang
        if ($camera->transactions()->exists()) {
            return back()->withErrors(['hapus' => "Kamera {$camera->nama} tidak bisa dihapus karena sudah punya transaksi."]);
        }

        $camera->delete();

        return redirect()->route('cameras.index')->with('success', 'Kamera berhasil dihapus');
    }
}
