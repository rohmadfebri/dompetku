<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan VIP - DompetKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50 text-gray-800 p-6">
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Laporan VIP (Real-Time)</h1>
            <a href="{{ route('transaksi.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-300">← Kembali</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <p class="text-xs text-gray-500">Total Pemasukan</p>
                <p class="text-lg font-bold text-emerald-600">Rp {{ number_format($pemasukan, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <p class="text-xs text-gray-500">Total Pengeluaran</p>
                <p class="text-lg font-bold text-rose-600">Rp {{ number_format($pengeluaran, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
                <p class="text-xs text-gray-500">Tabungan / Saldo</p>
                <p class="text-lg font-bold text-indigo-600">Rp {{ number_format($saldo, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-center font-semibold text-gray-700 mb-4">Visualisasi Keuangan DompetKu</h2>
            <div class="max-w-sm mx-auto">
                <canvas
                    id="laporanChart"
                    data-chart='@json([$pemasukan, $pengeluaran, max($saldo, 0)])'
                ></canvas>
            </div>
        </div>
    </div>

    <script>
        const canvas = document.getElementById('laporanChart');
        const chartData = JSON.parse(canvas.dataset.chart);

        new Chart(canvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Pemasukan', 'Pengeluaran', 'Tabungan/Saldo'],
                datasets: [{
                    data: chartData,
                    backgroundColor: [
                        '#10b981', // emerald-500
                        '#f43f5e', // rose-500
                        '#6366f1'  // indigo-500
                    ],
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