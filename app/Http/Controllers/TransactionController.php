<?php

namespace App\Http\Controllers;

use App\Models\Camera;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    private function rules(): array
    {
        return [
            'camera_id' => 'required|exists:cameras,id',
            'tipe' => 'required|in:Jual,Beli',
            'nama_pelanggan' => 'required|max:255',
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'required|integer|min:0',
            'tanggal' => 'required|date',
        ];
    }

    /**
     * Ubah stok kamera sesuai transaksi: Jual mengurangi, Beli menambah.
     * $arah = 1 untuk menerapkan transaksi, -1 untuk membatalkannya.
     */
    private function ubahStok(Transaction $transaction, int $arah): void
    {
        $camera = Camera::lockForUpdate()->findOrFail($transaction->camera_id);
        $selisih = ($transaction->tipe === 'Beli' ? 1 : -1) * $transaction->jumlah * $arah;

        if ($camera->stok + $selisih < 0) {
            throw ValidationException::withMessages([
                'jumlah' => "Stok {$camera->nama} tidak cukup (sisa {$camera->stok}).",
            ]);
        }

        $camera->update(['stok' => $camera->stok + $selisih]);
    }

    public function index()
    {
        $transactions = Transaction::with('camera')->latest('tanggal')->latest('id')->get();
        $cameras = Camera::orderBy('merk')->orderBy('nama')->get();

        return view('transactions.index', compact('transactions', 'cameras'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        // transaksi DB: kalau stok tidak cukup, semua perubahan dibatalkan
        DB::transaction(function () use ($data) {
            $transaction = new Transaction($data);
            $this->ubahStok($transaction, 1);
            $transaction->save();
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function update(Request $request, Transaction $transaction)
    {
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($data, $transaction) {
            $this->ubahStok($transaction, -1); // batalkan efek data lama
            $transaction->fill($data);
            $this->ubahStok($transaction, 1);  // terapkan data baru
            $transaction->save();
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diupdate');
    }

    public function destroy(Transaction $transaction)
    {
        DB::transaction(function () use ($transaction) {
            $this->ubahStok($transaction, -1);
            $transaction->delete();
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus');
    }

    /**
     * Nota transaksi untuk dicetak atau disimpan sebagai PDF.
     */
    public function print(Transaction $transaction)
    {
        $transaction->load('camera');

        return view('transactions.print', compact('transaction'));
    }
}
