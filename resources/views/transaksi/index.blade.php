<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DompetKu - Daftar Transaksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">
    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-5xl mx-auto px-6 py-3 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('transaksi.index') }}" class="text-xl font-bold text-indigo-600 tracking-tighter">
                DompetKu
            </a>

            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('transaksi.index') }}" class="font-medium text-indigo-600">Transaksi</a>
                <a href="{{ route('laporan.index') }}" class="font-medium text-gray-600 hover:text-gray-900">Laporan</a>

                <span class="hidden sm:block h-4 w-px bg-gray-200"></span>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                        onclick="return confirm('Yakin ingin logout?')"
                        class="px-3 py-1.5 bg-rose-50 text-rose-600 border border-rose-200 rounded-lg text-xs font-semibold hover:bg-rose-100 transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto p-6">
        @if(session('success'))
            <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-600 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Daftar Transaksi</h1>
            <a href="{{ route('transaksi.create') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700">
                + Tambah Transaksi
            </a>
        </div>

        <!-- Ringkasan Saldo -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <p class="text-xs text-gray-500">Total Pemasukan</p>
                <p class="text-xl font-bold text-emerald-600">Rp {{ number_format($pemasukan, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <p class="text-xs text-gray-500">Total Pengeluaran</p>
                <p class="text-xl font-bold text-rose-600">Rp {{ number_format($pengeluaran, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <p class="text-xs text-gray-500">Saldo Akhir</p>
                <p class="text-xl font-bold text-gray-900">Rp {{ number_format($saldo, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Search Bar -->
        <form action="{{ route('transaksi.index') }}" method="GET" class="flex gap-2 mb-4">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari berdasarkan keterangan..."
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >
            <button type="submit" class="px-4 py-2 bg-gray-900 text-white rounded-lg text-sm hover:bg-gray-800">Cari</button>
            @if(request('search'))
                <a href="{{ route('transaksi.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm hover:bg-gray-300">Reset</a>
            @endif
        </form>

        <!-- Tabel -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-100 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Keterangan</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3 text-right">Nominal</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($dataTransaksi as $item)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">
                            {{ $item->keterangan }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if($item->kategori?->tipe == 'pemasukan')
                                <span class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-semibold">
                                    {{ $item->kategori?->nama_kategori }}
                                </span>
                            @else
                                <span class="px-2 py-1 bg-rose-100 text-rose-700 rounded-full text-xs font-semibold">
                                    {{ $item->kategori?->nama_kategori ?? '-' }}
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm font-bold text-right {{ $item->kategori?->tipe == 'pemasukan' ? 'text-emerald-600' : 'text-rose-600' }}">
                            Rp {{ number_format($item->nominal, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-sm text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('transaksi.edit', $item->id) }}" class="px-2.5 py-1 bg-amber-100 text-amber-700 rounded text-xs font-medium hover:bg-amber-200">
                                    Edit
                                </a>

                                <form action="{{ route('transaksi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 bg-rose-100 text-rose-700 rounded text-xs font-medium hover:bg-rose-200">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-6 text-center text-sm text-gray-500">
                            Belum ada data transaksi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $dataTransaksi->links() }}
        </div>
    </main>
</body>
</html>