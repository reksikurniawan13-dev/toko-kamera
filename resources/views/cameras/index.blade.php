@extends('layouts.app')

@section('title', 'Data Kamera')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Data Kamera</h1>
        <button type="button" onclick="bukaForm()" class="bg-blue-500 text-white px-4 py-2 rounded-2xl">+ Tambah Kamera</button>
    </div>

    <table class="table-auto w-full bg-white">
        <thead>
            <tr class="bg-gray-300">
                <th class="border p-2">Nama Kamera</th>
                <th class="border p-2">Merk</th>
                <th class="border p-2">Jenis</th>
                <th class="border p-2">Harga</th>
                <th class="border p-2">Stok</th>
                <th class="border p-2">Deskripsi</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cameras as $c)
                <tr>
                    <td class="border p-2">{{ $c->nama }}</td>
                    <td class="border p-2">{{ $c->merk }}</td>
                    <td class="border p-2">{{ $c->jenis }}</td>
                    <td class="border p-2">Rp {{ number_format($c->harga, 0, ',', '.') }}</td>
                    <td class="border p-2 text-center">{{ $c->stok }}</td>
                    <td class="border p-2">{{ $c->deskripsi }}</td>
                    <td class="border p-2">
                        <div class="flex items-center justify-center gap-2">
                            <button type="button" onclick="bukaForm({{ $c }})" class="text-green-500" title="Edit" aria-label="Edit {{ $c->nama }}">
                                <span class="material-icons" aria-hidden="true">edit</span>
                            </button>
                            <button type="button" onclick="if (confirm('Yakin ingin menghapus kamera ini?')) { document.getElementById('hapus-{{ $c->id }}').submit() }" class="text-red-600" title="Hapus" aria-label="Hapus {{ $c->nama }}">
                                <span class="material-icons" aria-hidden="true">delete</span>
                            </button>
                        </div>
                        <form id="hapus-{{ $c->id }}" action="{{ route('cameras.destroy', $c) }}" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- satu modal untuk tambah dan edit --}}
    <div id="modal-kamera" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
        <div class="bg-white p-6 rounded shadow-lg w-96">
            <h2 id="judul-form" class="text-lg font-bold mb-4">Tambah Kamera</h2>
            <form id="form-kamera" method="POST">
                @csrf
                <input type="hidden" name="_method" value="POST">

                <label for="nama" class="text-sm">Nama Kamera</label>
                <input type="text" id="nama" name="nama" maxlength="255" class="w-full border p-2 mb-3 rounded" required>

                <label for="merk" class="text-sm">Merk</label>
                <input type="text" id="merk" name="merk" maxlength="255" class="w-full border p-2 mb-3 rounded" required>

                <label for="jenis" class="text-sm">Jenis</label>
                <select id="jenis" name="jenis" class="w-full border p-2 mb-3 rounded" required>
                    <option value="">Pilih jenis</option>
                    <option value="DSLR">DSLR</option>
                    <option value="Mirrorless">Mirrorless</option>
                    <option value="Kamera Saku">Kamera Saku</option>
                    <option value="Action Cam">Action Cam</option>
                </select>

                <label for="harga" class="text-sm">Harga Jual (Rp)</label>
                <input type="number" id="harga" name="harga" min="0" class="w-full border p-2 mb-3 rounded" required>

                <label for="stok" class="text-sm">Stok</label>
                <input type="number" id="stok" name="stok" min="0" class="w-full border p-2 mb-3 rounded" required>

                <label for="deskripsi" class="text-sm">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="w-full border p-2 mb-3 rounded"></textarea>

                <div class="flex justify-end gap-2 mt-2">
                    <button type="button" onclick="tutupForm()" class="text-gray-500">Batal</button>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-2xl">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // item kosong = tambah, item berisi data kamera = edit
        function bukaForm(item = null) {
            const form = document.getElementById('form-kamera');
            form.action = item ? "{{ url('cameras') }}/" + item.id : "{{ route('cameras.store') }}";
            form.elements['_method'].value = item ? 'PUT' : 'POST';
            document.getElementById('judul-form').textContent = item ? 'Edit Kamera' : 'Tambah Kamera';

            for (const kolom of ['nama', 'merk', 'jenis', 'harga', 'stok', 'deskripsi']) {
                form.elements[kolom].value = item ? (item[kolom] ?? '') : '';
            }

            const modal = document.getElementById('modal-kamera');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupForm() {
            document.getElementById('modal-kamera').classList.replace('flex', 'hidden');
        }
    </script>
@endsection
