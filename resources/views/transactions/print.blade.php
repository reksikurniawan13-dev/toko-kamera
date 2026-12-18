<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php($nomor = 'TRX-'.str_pad($transaction->id, 4, '0', STR_PAD_LEFT))
    <title>Nota {{ $nomor }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 print:bg-white">
    <div class="max-w-xl mx-auto my-8 bg-white p-8 shadow print:shadow-none print:my-0">
        <div class="flex justify-between items-start border-b pb-4 mb-4">
            <div>
                <h1 class="text-2xl font-bold text-blue-600">{{ config('app.name') }}</h1>
                <p class="text-sm text-gray-500">Toko Jual Beli Kamera</p>
            </div>
            <div class="text-right text-sm">
                <p class="text-base font-semibold">Nota {{ $transaction->tipe === 'Jual' ? 'Penjualan' : 'Pembelian' }}</p>
                <p>No: {{ $nomor }}</p>
                <p>Tanggal: {{ $transaction->tanggal->format('d/m/Y') }}</p>
            </div>
        </div>

        <p class="text-sm mb-4">
            {{ $transaction->tipe === 'Jual' ? 'Pembeli' : 'Penjual' }}: <span class="font-semibold">{{ $transaction->nama_pelanggan }}</span>
        </p>

        <table class="w-full text-sm mb-6">
            <thead>
                <tr class="border-b text-left">
                    <th class="py-2">Kamera</th>
                    <th class="py-2 text-center">Jumlah</th>
                    <th class="py-2 text-right">Harga Satuan</th>
                    <th class="py-2 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b">
                    <td class="py-2">{{ $transaction->camera->merk }} {{ $transaction->camera->nama }} ({{ $transaction->camera->jenis }})</td>
                    <td class="py-2 text-center">{{ $transaction->jumlah }}</td>
                    <td class="py-2 text-right">Rp {{ number_format($transaction->harga_satuan, 0, ',', '.') }}</td>
                    <td class="py-2 text-right">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="py-2 text-right font-bold">Total</td>
                    <td class="py-2 text-right font-bold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <p class="text-xs text-gray-500">Terima kasih telah bertransaksi di {{ config('app.name') }}.</p>

        {{-- tombol tidak ikut tercetak --}}
        <div class="mt-6 flex gap-2 print:hidden">
            <button type="button" onclick="window.print()" class="bg-blue-500 text-white px-4 py-2 rounded-2xl">Cetak / Simpan PDF</button>
            <a href="{{ route('transactions.index') }}" class="px-4 py-2 text-gray-500">Kembali</a>
        </div>
    </div>
</body>
</html>
