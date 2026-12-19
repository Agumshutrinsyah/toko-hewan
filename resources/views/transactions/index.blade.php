<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Toko Hewan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800 font-sans">

@include('navbar')

<div class="max-w-3xl mx-auto px-4 py-8">

    <div class="bg-white rounded-xl shadow-sm border p-6">

        <h1 class="text-2xl font-bold mb-2">Input Transaksi</h1>
        <p class="text-sm text-gray-500 mb-6">
            Tambahkan beberapa barang dalam satu transaksi.
        </p>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex justify-end mb-5">
            <button type="button" onclick="bukaModal()"
                class="bg-green-600 hover:bg-green-700 text-white
                       px-4 py-2 rounded-lg text-sm font-semibold">
                + Tambah Barang Baru
            </button>
        </div>

        <form action="{{ route('transactions.store') }}"
              method="POST" id="formTransaksi">
            @csrf

            <div id="daftarBarang" class="space-y-4">

                <div class="barang-item border rounded-lg p-4 bg-slate-50">

                    <div class="flex justify-between mb-3">
                        <h3 class="font-semibold">Barang 1</h3>
                    </div>

                    <label class="block text-sm font-medium mb-2">
                        Pilih Barang
                    </label>

                    <select name="product_id[]"
                        class="pilihan-barang w-full border rounded-lg p-3 mb-3"
                        required onchange="hitungTotal()">

                        <option value="">-- Pilih Barang --</option>

                        @foreach($products as $p)
                            <option value="{{ $p->id }}"
                                data-harga="{{ $p->harga }}"
                                data-stok="{{ $p->stok }}">
                                {{ $p->nama_barang }}
                                - Rp {{ number_format($p->harga, 0, ',', '.') }}
                                (Stok: {{ $p->stok }})
                            </option>
                        @endforeach

                    </select>

                    <label class="block text-sm font-medium mb-2">
                        Jumlah
                    </label>

                    <input type="number" name="quantity[]"
                        min="1" value="1"
                        class="jumlah-barang w-full border rounded-lg p-3"
                        required oninput="hitungTotal()">

                    <p class="subtotal text-sm text-blue-600 font-semibold mt-3">
                        Subtotal: Rp 0
                    </p>

                </div>

            </div>

            <button type="button" onclick="tambahBarang()"
                class="mt-5 w-full border-2 border-dashed border-blue-400
                       text-blue-600 hover:bg-blue-50
                       py-3 rounded-lg font-semibold">
                + Tambah Barang Lain
            </button>

            <div class="mt-6 bg-blue-50 p-5 rounded-lg">
                <p class="text-sm text-gray-600">Total Pembayaran</p>
                <h2 id="totalHarga" class="text-2xl font-bold text-blue-700">
                    Rp 0
                </h2>
            </div>

            <button type="submit"
                class="mt-5 w-full bg-blue-600 hover:bg-blue-700
                       text-white py-3 rounded-lg font-semibold">
                Simpan Semua Transaksi
            </button>

        </form>
    </div>
</div>

<!-- MODAL TAMBAH BARANG BARU -->
<div id="modalBarang"
    class="hidden fixed inset-0 bg-black bg-opacity-50
           items-center justify-center p-4 z-50">

    <div class="bg-white rounded-xl p-6 w-full max-w-lg">

        <div class="flex justify-between mb-5">
            <h2 class="text-xl font-bold">Tambah Barang Baru</h2>
            <button type="button" onclick="tutupModal()"
                class="text-2xl text-gray-500">&times;</button>
        </div>

        <form action="{{ route('transactions.products.store') }}"
              method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold mb-1">
                    Nama Barang
                </label>
                <input type="text" name="nama_barang"
                    class="w-full border rounded-lg p-3" required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">
                    Harga
                </label>
                <input type="number" name="harga" min="0"
                    class="w-full border rounded-lg p-3" required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">
                    Stok
                </label>
                <input type="number" name="stok" min="0"
                    class="w-full border rounded-lg p-3" required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1">
                    Deskripsi
                </label>
                <textarea name="deskripsi"
                    class="w-full border rounded-lg p-3"
                    rows="3" required></textarea>
            </div>

            <button type="submit"
                class="w-full bg-green-600 text-white py-3 rounded-lg
                       font-semibold hover:bg-green-700">
                Simpan Barang
            </button>
        </form>
    </div>
</div>

<script>
    const daftarBarang = document.getElementById('daftarBarang');

    function tambahBarang() {
        const pertama = document.querySelector('.barang-item');
        const baru = pertama.cloneNode(true);

        baru.querySelector('select').value = '';
        baru.querySelector('input').value = 1;
        baru.querySelector('.subtotal').textContent = 'Subtotal: Rp 0';

        const nomor = daftarBarang.querySelectorAll('.barang-item').length + 1;

        baru.querySelector('h3').textContent = 'Barang ' + nomor;

        const header = baru.querySelector('.flex');

        const tombol = document.createElement('button');
        tombol.type = 'button';
        tombol.textContent = 'Hapus';
        tombol.className = 'text-red-600 text-sm font-semibold';
        tombol.onclick = function() {
            baru.remove();
            perbaruiNomor();
            hitungTotal();
        };

        header.appendChild(tombol);
        daftarBarang.appendChild(baru);

        hitungTotal();
    }

    function perbaruiNomor() {
        document.querySelectorAll('.barang-item').forEach((item, index) => {
            item.querySelector('h3').textContent = 'Barang ' + (index + 1);
        });
    }

    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function hitungTotal() {
        let total = 0;

        document.querySelectorAll('.barang-item').forEach(item => {
            const select = item.querySelector('select');
            const jumlah = item.querySelector('input');
            const option = select.options[select.selectedIndex];

            const harga = Number(option?.dataset.harga || 0);
            const stok = Number(option?.dataset.stok || 0);
            const qty = Number(jumlah.value || 0);

            const subtotal = harga * qty;

            item.querySelector('.subtotal').textContent =
                'Subtotal: ' + formatRupiah(subtotal);

            if (select.value && qty > stok) {
                jumlah.setCustomValidity('Jumlah melebihi stok tersedia (' + stok + ').');
            } else {
                jumlah.setCustomValidity('');
            }

            total += subtotal;
        });

        document.getElementById('totalHarga').textContent =
            formatRupiah(total);
    }

    function bukaModal() {
        const modal = document.getElementById('modalBarang');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModal() {
        const modal = document.getElementById('modalBarang');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>

</body>
</html>