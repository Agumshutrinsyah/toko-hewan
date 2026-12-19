<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk - Toko Hewan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">

    @include('navbar')

    <div class="max-w-6xl mx-auto px-4 py-8">

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-5">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-6 rounded shadow mb-6">
            <h1 class="text-2xl font-bold">TOKO HEWAN</h1>
            <h2 class="text-lg font-semibold mt-2">Manajemen Data Produk</h2>
            <p class="text-gray-500 text-sm">
                Sistem Informasi Penjualan dan Persediaan Produk Hewan
            </p>

            <div class="flex flex-wrap gap-2 mt-5">
                <button onclick="toggle_modal()"
                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    + Tambah Produk
                </button>

                <a href="{{ route('products.pdf') }}"
                    class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    Download PDF
                </a>
            </div>
        </div>

        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-4">Nama Produk</th>
                        <th class="p-4">Harga</th>
                        <th class="p-4">Stok</th>
                        <th class="p-4">Deskripsi</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $p)
                    <tr class="border-t">
                        <td class="p-4">{{ $p->nama_barang }}</td>
                        <td class="p-4">
                            Rp {{ number_format($p->harga, 0, ',', '.') }}
                        </td>
                        <td class="p-4">{{ $p->stok }} pcs</td>
                        <td class="p-4">{{ $p->deskripsi }}</td>
                        <td class="p-4 text-center whitespace-nowrap">
                            <button
                                data-item="{{ json_encode($p) }}"
                                onclick="toggle_edit_from_btn(this)"
                                class="bg-yellow-500 text-white px-3 py-1 rounded">
                                Edit
                            </button>

                            <button
                                data-id="{{ $p->id }}"
                                onclick="hapus_item_from_btn(this)"
                                class="bg-red-600 text-white px-3 py-1 rounded">
                                Hapus
                            </button>

                            <form id="form_delete_{{ $p->id }}"
                                action="{{ route('products.destroy', $p->id) }}"
                                method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-gray-500">
                            Belum ada produk hewan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Produk -->
    <div id="modal_tambah_item"
        class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4">

        <div class="bg-white p-6 rounded shadow w-full max-w-md">
            <h2 class="text-xl font-bold mb-4">Tambah Produk Hewan</h2>

            <form action="{{ route('products.store') }}" method="POST">
                @csrf

                <label class="block mb-1">Nama Produk</label>
                <input type="text" name="nama_barang"
                    placeholder="Contoh: Makanan Kucing Whiskas"
                    class="border p-2 w-full rounded mb-3" required>

                <label class="block mb-1">Harga (Rp)</label>
                <input type="number" name="harga" min="0"
                    placeholder="Contoh: 50000"
                    class="border p-2 w-full rounded mb-3" required>

                <label class="block mb-1">Stok</label>
                <input type="number" name="stok" min="0"
                    placeholder="Contoh: 20"
                    class="border p-2 w-full rounded mb-3" required>

                <label class="block mb-1">Deskripsi</label>
                <textarea name="deskripsi"
                    placeholder="Contoh: Makanan kucing rasa tuna"
                    class="border p-2 w-full rounded mb-4"
                    required></textarea>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="toggle_modal()"
                        class="bg-gray-400 text-white px-4 py-2 rounded">
                        Batal
                    </button>

                    <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Produk -->
    <div id="modal_edit_item"
        class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4">

        <div class="bg-white p-6 rounded shadow w-full max-w-md">
            <h2 class="text-xl font-bold mb-4">Edit Produk</h2>

            <form id="form_edit" method="POST">
                @csrf
                @method('PUT')

                <label class="block mb-1">Nama Produk</label>
                <input type="text" id="edit_nama_barang"
                    name="nama_barang" class="border p-2 w-full rounded mb-3" required>

                <label class="block mb-1">Harga (Rp)</label>
                <input type="number" id="edit_harga"
                    name="harga" min="0" class="border p-2 w-full rounded mb-3" required>

                <label class="block mb-1">Stok</label>
                <input type="number" id="edit_stok"
                    name="stok" min="0" class="border p-2 w-full rounded mb-3" required>

                <label class="block mb-1">Deskripsi</label>
                <textarea id="edit_deskripsi" name="deskripsi"
                    class="border p-2 w-full rounded mb-4" required></textarea>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="close_edit_modal()"
                        class="bg-gray-400 text-white px-4 py-2 rounded">
                        Batal
                    </button>

                    <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggle_modal() {
            const modal = document.getElementById('modal_tambah_item');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }

        function toggle_edit_from_btn(button) {
            const item = JSON.parse(button.dataset.item);
            const modal = document.getElementById('modal_edit_item');

            document.getElementById('form_edit').action =
                `/products/${item.id}`;

            document.getElementById('edit_nama_barang').value =
                item.nama_barang ?? '';

            document.getElementById('edit_harga').value =
                item.harga ?? '';

            document.getElementById('edit_stok').value =
                item.stok ?? '';

            document.getElementById('edit_deskripsi').value =
                item.deskripsi ?? '';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function close_edit_modal() {
            const modal = document.getElementById('modal_edit_item');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function hapus_item_from_btn(button) {
            const id = button.dataset.id;

            if (confirm('Yakin ingin menghapus produk ini?')) {
                document.getElementById(`form_delete_${id}`).submit();
            }
        }
    </script>

</body>
</html>
