<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dasbor Admin - Aero.Snap</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#EAF4FF] text-[#243B53]">

    <div class="flex min-h-screen flex-row">

        <!-- SIDEBAR -->
        <aside class="w-64 min-w-64 shrink-0 border-r border-[#CFE5FA] bg-white p-5 min-h-screen">

            <!-- LOGO -->
            <a href="{{ route('admin.dashboard') }}" class="mb-8 flex items-center gap-3">
                <img
                    src="{{ asset('images/aero-snap-logo.webp.png') }}"
                    alt="Logo Aero.Snap"
                    class="h-14 w-14 object-contain"
                >
                <div>
                    <h1 class="text-xl font-bold tracking-tight">Aero.Snap</h1>
                    <p class="text-xs text-[#8DBCE5]">Panel Admin</p>
                </div>
            </a>

            <!-- MENU UTAMA -->
            <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-gray-400">
                Menu Utama
            </p>

            <nav class="grid grid-cols-2 gap-2 lg:grid-cols-1">

                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 rounded-xl bg-[#326FA6] px-4 py-3 text-sm font-semibold text-white">
                    <span>▦</span>
                    Overview
                </a>

                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-gray-500 transition hover:bg-[#EAF4FF] hover:text-[#326FA6]">
                    <span>♙</span>
                    Pengguna
                </a>

                <a href="{{ route('admin.plans.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-gray-500 transition hover:bg-[#EAF4FF] hover:text-[#326FA6]">
                    <span>◇</span>
                    Paket
                </a>

                <a href="{{ route('admin.transactions.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-gray-500 transition hover:bg-[#EAF4FF] hover:text-[#326FA6]">
                    <span>▤</span>
                    Transaksi
                </a>

                <a href="{{ route('admin.subscriptions.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-gray-500 transition hover:bg-[#EAF4FF] hover:text-[#326FA6]">
                    <span>◷</span>
                    Subscriptions
                </a>

            </nav>

            <!-- INFORMASI -->
            <div class="mt-8 rounded-2xl bg-[#EAF4FF] p-4">
                <p class="text-sm font-semibold">Little moments.</p>
                <p class="text-sm text-[#326FA6]">Big memories.</p>
                <p class="mt-2 text-xs text-gray-500">
                    Manage your Aero.Snap platform.
                </p>
            </div>

            <!-- ADMIN PROFILE -->
            <div class="mt-6 border-t border-gray-100 pt-5">
                <div class="mb-4 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#CFE5FA] font-bold text-[#326FA6]">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full rounded-xl border border-red-100 px-4 py-2.5 text-sm font-medium text-red-500 transition hover:bg-red-50">
                        Keluar
                    </button>
                </form>
            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="min-w-0 flex-1 overflow-x-hidden p-5 sm:p-8">

            <!-- HEADER -->
            <header class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <p class="text-sm font-medium text-[#8DBCE5]">
                        Aero.Snap / Overview
                    </p>

                    <h2 class="mt-1 text-2xl font-bold sm:text-3xl">
                        Ringkasan Dasbor
                    </h2>

                    <p class="mt-2 text-sm text-gray-500">
                        Selamat datang kembali, {{ auth()->user()->name }}!
                    </p>
                </div>

                <div class="rounded-xl border border-[#CFE5FA] bg-white px-4 py-3">
                    <p class="text-xs text-gray-400">Masuk sebagai</p>
                    <p class="text-sm font-semibold text-[#326FA6]">
                        Administrator
                    </p>
                </div>
            </header>

            <!-- STATISTICS -->
            <section>
                <div class="mb-4">
                    <h3 class="text-lg font-bold">Ringkasan Platform</h3>
                    <p class="text-sm text-gray-500">
                        Informasi utama Aero.Snap.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                    <!-- TOTAL PENGGUNA -->
                    <div class="rounded-2xl border border-[#CFE5FA] bg-white p-5 shadow-sm">
                        <div class="mb-5 flex items-center justify-between">
                            <span class="text-sm text-gray-500">Total Pengguna</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAF4FF] text-xl">♙</span>
                        </div>

                        <h4 class="text-3xl font-bold">{{ $totalUsers }}</h4>
                        <p class="mt-2 text-xs text-gray-400">Pengguna terdaftar</p>
                    </div>

                    <!-- PAKET AKTIF -->
                    <div class="rounded-2xl border border-[#CFE5FA] bg-white p-5 shadow-sm">
                        <div class="mb-5 flex items-center justify-between">
                            <span class="text-sm text-gray-500">Paket Aktif</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAF4FF] text-xl">◇</span>
                        </div>

                        <h4 class="text-3xl font-bold">{{ $activePlans }}</h4>
                        <p class="mt-2 text-xs text-gray-400">Paket tersedia</p>
                    </div>

                    <!-- TRANSAKSI MENUNGGU -->
                    <div class="rounded-2xl border border-[#CFE5FA] bg-white p-5 shadow-sm">
                        <div class="mb-5 flex items-center justify-between">
                            <span class="text-sm text-gray-500">Transaksi Menunggu</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAF4FF] text-xl">▤</span>
                        </div>

                        <h4 class="text-3xl font-bold">{{ $pendingTransactions }}</h4>
                        <p class="mt-2 text-xs text-gray-400">Menunggu konfirmasi pembayaran</p>
                    </div>

                    <!-- LANGGANAN AKTIF -->
                    <div class="rounded-2xl border border-[#CFE5FA] bg-white p-5 shadow-sm">
                        <div class="mb-5 flex items-center justify-between">
                            <span class="text-sm text-gray-500">Langganan Aktif</span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAF4FF] text-xl">◷</span>
                        </div>

                        <h4 class="text-3xl font-bold">{{ $activeSubscriptions }}</h4>
                        <p class="mt-2 text-xs text-gray-400">Langganan yang masih aktif</p>
                    </div>

                </div>
            </section>

            <!-- RECENT ACTIVITY -->
            <section class="mt-8 rounded-2xl border border-[#CFE5FA] bg-white p-5 shadow-sm sm:p-6">

                <div class="mb-6">
                    <h3 class="text-lg font-bold">Aktivitas Terbaru</h3>
                    <p class="text-sm text-gray-500">
                        Pantau aktivitas yang terjadi di platform.
                    </p>
                </div>

                <div class="rounded-xl bg-[#EAF4FF] px-4 py-10 text-center">
                    <div class="mb-3 text-3xl">▤</div>
                    <p class="font-semibold">Belum ada aktivitas</p>
                    <p class="mt-1 text-sm text-gray-500">
                        Aktivitas terbaru akan ditampilkan di sini.
                    </p>
                </div>

            </section>

            <!-- FOOTER -->
            <footer class="mt-8 text-center text-xs text-gray-400">
                © {{ date('Y') }} Aero.Snap. Little moments. Big memories.
            </footer>

        </main>
    </div>

</body>
</html>
