@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Transaksi Jual Beli</h1>
        <button type="button" onclick="bukaForm()" class="bg-blue-500 text-white px-4 py-2 rounded-2xl">+ Tambah Transaksi</button>
    </div>

    <p class="text-sm text-gray-500 mb-3">Jual = toko menjual ke pelanggan (stok berkurang). Beli = toko membeli dari pelanggan atau supplier (stok bertambah).</p>

    <table class="table-auto w-full bg-white">
        <thead>
            <tr class="bg-gray-300">
                <th class="border p-2">Tanggal</th>
                <th class="border p-2">Tipe</th>
                <th class="border p-2">Pelanggan</th>
                <th class="border p-2">Kamera</th>
                <th class="border p-2">Jumlah</th>
                <th class="border p-2">Harga Satuan</th>
                <th class="border p-2">Total</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transactions as $t)
                <tr>
                    <td class="border p-2">{{ $t->tanggal->format('d/m/Y') }}</td>
                    <td class="border p-2 text-center">
                        <span class="px-2 py-1 rounded text-xs font-medium {{ $t->tipe === 'Jual' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ $t->tipe }}</span>
                    </td>
                    <td class="border p-2">{{ $t->nama_pelanggan }}</td>
                    <td class="border p-2">{{ $t->camera->merk }} {{ $t->camera->nama }}</td>
                    <td class="border p-2 text-center">{{ $t->jumlah }}</td>
                    <td class="border p-2">Rp {{ number_format($t->harga_satuan, 0, ',', '.') }}</td>
                    <td class="border p-2">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                    <td class="border p-2">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('transactions.print', $t) }}" target="_blank" class="text-blue-500" title="Cetak nota" aria-label="Cetak nota {{ $t->nama_pelanggan }}">
                                <span class="material-icons" aria-hidden="true">print</span>
                            </a>
                            <button type="button" onclick="bukaForm({{ $t }})" class="text-green-500" title="Edit" aria-label="Edit transaksi {{ $t->nama_pelanggan }}">
                                <span class="material-icons" aria-hidden="true">edit</span>
                            </button>
                            <button type="button" onclick="if (confirm('Yakin ingin menghapus transaksi ini? Stok kamera akan dikembalikan.')) { document.getElementById('hapus-{{ $t->id }}').submit() }" class="text-red-600" title="Hapus" aria-label="Hapus transaksi {{ $t->nama_pelanggan }}">
                                <span class="material-icons" aria-hidden="true">delete</span>
                            </button>
                        </div>
                        <form id="hapus-{{ $t->id }}" action="{{ route('transactions.destroy', $t) }}" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- satu modal untuk tambah dan edit --}}
    <div id="modal-transaksi" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
        <div class="bg-white p-6 rounded shadow-lg w-96">
            <h2 id="judul-form" class="text-lg font-bold mb-4">Tambah Transaksi</h2>
            <form id="form-transaksi" method="POST">
                @csrf
                <input type="hidden" name="_method" value="POST">

                <label for="tanggal" class="text-sm">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" class="w-full border p-2 mb-3 rounded" required>

                <label for="tipe" class="text-sm">Tipe</label>
                <select id="tipe" name="tipe" class="w-full border p-2 mb-3 rounded" required>
                    <option value="Jual">Jual (toko menjual)</option>
                    <option value="Beli">Beli (toko membeli)</option>
                </select>

                <label for="camera_id" class="text-sm">Kamera</label>
                {{-- pilih kamera = harga satuan terisi harga jual kamera itu (masih bisa diubah) --}}
                <select id="camera_id" name="camera_id" class="w-full border p-2 mb-3 rounded" required
                        onchange="this.form.elements['harga_satuan'].value = this.selectedOptions[0].dataset.harga || ''">
                    <option value="">Pilih kamera</option>
                    @foreach ($cameras as $c)
                        <option value="{{ $c->id }}" data-harga="{{ $c->harga }}">{{ $c->merk }} {{ $c->nama }} (stok {{ $c->stok }})</option>
                    @endforeach
                </select>

                <label for="nama_pelanggan" class="text-sm">Nama Pelanggan</label>
                <input type="text" id="nama_pelanggan" name="nama_pelanggan" maxlength="255" class="w-full border p-2 mb-3 rounded" required>

                <label for="jumlah" class="text-sm">Jumlah</label>
                <input type="number" id="jumlah" name="jumlah" min="1" class="w-full border p-2 mb-3 rounded" required>

                <label for="harga_satuan" class="text-sm">Harga Satuan (Rp)</label>
                <input type="number" id="harga_satuan" name="harga_satuan" min="0" class="w-full border p-2 mb-3 rounded" required>

                <div class="flex justify-end gap-2 mt-2">
                    <button type="button" onclick="tutupForm()" class="text-gray-500">Batal</button>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-2xl">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // item kosong = tambah, item berisi data transaksi = edit
        function bukaForm(item = null) {
            const form = document.getElementById('form-transaksi');
            form.action = item ? "{{ url('transactions') }}/" + item.id : "{{ route('transactions.store') }}";
            form.elements['_method'].value = item ? 'PUT' : 'POST';
            document.getElementById('judul-form').textContent = item ? 'Edit Transaksi' : 'Tambah Transaksi';

            // tanggal baru = hari ini menurut jam laptop (en-CA memberi format YYYY-MM-DD)
            const nilai = item ?? { tanggal: new Date().toLocaleDateString('en-CA'), tipe: 'Jual' };
            for (const kolom of ['tanggal', 'tipe', 'camera_id', 'nama_pelanggan', 'jumlah', 'harga_satuan']) {
                form.elements[kolom].value = nilai[kolom] ?? '';
            }

            const modal = document.getElementById('modal-transaksi');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupForm() {
            document.getElementById('modal-transaksi').classList.replace('flex', 'hidden');
        }
    </script>
@endsection
