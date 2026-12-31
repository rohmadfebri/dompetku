<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DompetKu - Laporan</title>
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
                <a href="{{ route('transaksi.index') }}" class="font-medium text-gray-600 hover:text-gray-900">Transaksi</a>
                <a href="{{ route('laporan.index') }}" class="font-medium text-indigo-600">Laporan</a>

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
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Laporan Keuangan</h1>
            <a href="{{ route('transaksi.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-300">
                ← Kembali
            </a>
        </div>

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

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-center font-semibold text-gray-700 mb-4">Visualisasi Keuangan DompetKu</h2>
            <div class="max-w-sm mx-auto">
                <canvas
                    id="laporanChart"
                    data-pemasukan="{{ (int) $pemasukan }}"
                    data-pengeluaran="{{ (int) $pengeluaran }}"
                    data-saldo="{{ (int) max($saldo, 0) }}"
                ></canvas>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const canvas = document.getElementById('laporanChart');
        const chartData = [
            Number(canvas.dataset.pemasukan),
            Number(canvas.dataset.pengeluaran),
            Number(canvas.dataset.saldo)
        ];

        new Chart(canvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Pemasukan', 'Pengeluaran', 'Saldo Akhir'],
                datasets: [{
                    data: chartData,
                    backgroundColor: ['#10b981', '#f43f5e', '#6366f1'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
</body>
</html>