<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DompetKu')</title>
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
                <a href="{{ route('transaksi.index') }}"
                   class="font-medium transition {{ request()->routeIs('transaksi.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                    Transaksi
                </a>
                <a href="{{ route('laporan.index') }}"
                   class="font-medium transition {{ request()->routeIs('laporan.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                    Laporan
                </a>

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

    <!-- Konten Utama -->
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

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>