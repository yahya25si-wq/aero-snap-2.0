<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - Admin Aero.Snap</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#EAF4FF] text-[#243B53]">

    <div class="flex min-h-screen flex-col lg:flex-row">

        <!-- SIDEBAR -->
        <aside class="w-full border-b border-[#CFE5FA] bg-white p-5 lg:min-h-screen lg:w-64 lg:border-b-0 lg:border-r">

            <!-- LOGO AERO.SNAP -->
            <div class="mb-8 flex items-center gap-3">
                <img
                    src="{{ asset('images/aero-snap-logo.webp.png') }}"
                    alt="Logo Aero.Snap"
                    class="h-14 w-14 shrink-0 object-contain"
                >

                <div>
                    <h1 class="text-xl font-bold">Aero.Snap</h1>
                    <p class="text-xs text-[#8DBCE5]">Panel Admin</p>
                </div>
            </div>

            <!-- MENU UTAMA -->
            <p class="mb-3 text-xs font-semibold uppercase tracking-wider text-gray-400">
                Menu Utama
            </p>

            <nav class="grid grid-cols-2 gap-2 lg:grid-cols-1">

                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-gray-500 transition hover:bg-[#EAF4FF] hover:text-[#326FA6]">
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

                <!-- TRANSAKSI AKTIF -->
                <a href="{{ route('admin.transactions.index') }}"
                    class="flex items-center gap-3 rounded-xl bg-[#326FA6] px-4 py-3 text-sm font-semibold text-white">
                    <span>▤</span>
                    Transaksi
                </a>

                <a href="{{ route('admin.subscriptions.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-gray-500 transition hover:bg-[#EAF4FF] hover:text-[#326FA6]">
                    <span>◷</span>
                    Subscriptions
                </a>

            </nav>

            <!-- BRAND INFO -->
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
        <main class="min-w-0 flex-1 p-5 sm:p-8">

            <!-- HEADER -->
            <header class="mb-8">
                <p class="text-sm font-medium text-[#8DBCE5]">
                    Aero.Snap / Transaksi
                </p>

                <h2 class="mt-1 text-2xl font-bold sm:text-3xl">
                    Manajemen Transaksi
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Kelola dan periksa pembayaran pengguna Aero.Snap.
                </p>
            </header>

            <!-- FLASH MESSAGE -->
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    <p class="mb-2 font-semibold">Terjadi kesalahan:</p>
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- SUMMARY -->
            <section class="mb-6 grid grid-cols-1 gap-5 md:grid-cols-3">

                <div class="rounded-2xl border border-[#CFE5FA] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Total Transaksi</p>
                            <h3 class="mt-2 text-3xl font-bold">
                                {{ $transactions->count() }}
                            </h3>
                            <p class="mt-1 text-xs text-gray-400">
                                Seluruh transaksi pembayaran.
                            </p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#EAF4FF] text-2xl">
                            ▤
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#CFE5FA] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Menunggu</p>
                            <h3 class="mt-2 text-3xl font-bold text-yellow-600">
                                {{ $transactions->where('status', 'pending')->count() }}
                            </h3>
                            <p class="mt-1 text-xs text-gray-400">
                                Menunggu pemeriksaan admin.
                            </p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-yellow-50 text-2xl">
                            ◷
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-[#CFE5FA] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Lunas</p>
                            <h3 class="mt-2 text-3xl font-bold text-green-600">
                                {{ $transactions->where('status', 'paid')->count() }}
                            </h3>
                            <p class="mt-1 text-xs text-gray-400">
                                Pembayaran telah disetujui.
                            </p>
                        </div>
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-2xl">
                            ✓
                        </div>
                    </div>
                </div>

            </section>

            <!-- TRANSACTIONS TABLE -->
            <section class="overflow-hidden rounded-2xl border border-[#CFE5FA] bg-white shadow-sm">

                <!-- TABLE HEADER -->
                <div class="border-b border-gray-100 p-5 sm:p-6">
                    <h3 class="text-lg font-bold">Semua Transaksi</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Daftar seluruh transaksi pembayaran pengguna.
                    </p>
                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[1100px] text-left text-sm">

                        <thead class="bg-[#EAF4FF] text-xs uppercase tracking-wider text-[#326FA6]">
                            <tr>
                                <th class="px-6 py-4">User</th>
                                <th class="px-6 py-4">Paket</th>
                                <th class="px-6 py-4">Amount</th>
                                <th class="px-6 py-4">Metode Pembayaran</th>
                                <th class="px-6 py-4">Bukti Pembayaran</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Reviewed By</th>
                                <th class="px-6 py-4">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse ($transactions as $transaction)

                                <tr class="transition hover:bg-[#F7FBFF]">

                                    <!-- USER -->
                                    <td class="px-6 py-5">
                                        <p class="font-semibold">
                                            {{ $transaction->user?->name ?? 'User tidak ditemukan' }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-400">
                                            {{ $transaction->user?->email ?? '-' }}
                                        </p>
                                    </td>

                                    <!-- PAKET -->
                                    <td class="px-6 py-5">
                                        {{ $transaction->plan?->name ?? '-' }}
                                    </td>

                                    <!-- AMOUNT -->
                                    <td class="whitespace-nowrap px-6 py-5 font-semibold">
                                        Rp{{ number_format((float) $transaction->amount, 0, ',', '.') }}
                                    </td>

                                    <!-- METODE PEMBAYARAN -->
                                    <td class="px-6 py-5">
                                        {{ $transaction->payment_method ?? '-' }}
                                    </td>

                                    <!-- BUKTI PEMBAYARAN -->
                                    <td class="px-6 py-5">
                                        @if ($transaction->payment_proof)
                                            <a href="{{ asset('storage/' . $transaction->payment_proof) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="font-semibold text-[#326FA6] hover:underline">
                                                Lihat Bukti
                                            </a>
                                        @else
                                            <span class="text-gray-400">
                                                Belum ada
                                            </span>
                                        @endif
                                    </td>

                                    <!-- STATUS -->
                                    <td class="px-6 py-5">

                                        @if ($transaction->status === 'paid')
                                            <span class="whitespace-nowrap rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                                Lunas
                                            </span>

                                        @elseif ($transaction->status === 'rejected' || $transaction->status === 'failed')
                                            <span class="whitespace-nowrap rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                                Ditolak
                                            </span>

                                        @else
                                            <span class="whitespace-nowrap rounded-full bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-700">
                                                Menunggu
                                            </span>
                                        @endif

                                    </td>

                                    <!-- REVIEWED BY -->
                                    <td class="px-6 py-5">
                                        {{ $transaction->reviewer?->name ?? '-' }}
                                    </td>

                                    <!-- AKSI -->
                                    <td class="min-w-[220px] px-6 py-5">

                                        @if ($transaction->status === 'pending')

                                            <div class="flex flex-col gap-3">

                                                <!-- APPROVE -->
                                                <form
                                                    action="{{ route('admin.transactions.approve', $transaction->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menyetujui pembayaran ini?')">

                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="w-full rounded-lg bg-green-50 px-4 py-2 text-xs font-semibold text-green-700 transition hover:bg-green-100">
                                                        Setujui
                                                    </button>

                                                </form>

                                                <!-- REJECT -->
                                                <form
                                                    action="{{ route('admin.transactions.reject', $transaction->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')">

                                                    @csrf
                                                    @method('PATCH')

                                                    <textarea
                                                        name="admin_note"
                                                        rows="2"
                                                        maxlength="1000"
                                                        placeholder="Alasan penolakan (opsional)"
                                                        class="mb-2 w-full rounded-lg border border-gray-200 px-3 py-2 text-xs outline-none focus:border-[#8DBCE5]"></textarea>

                                                    <button type="submit"
                                                        class="w-full rounded-lg bg-red-50 px-4 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100">
                                                        Tolak
                                                    </button>

                                                </form>

                                            </div>

                                        @else

                                            <span class="text-xs text-gray-400">
                                                Sudah diperiksa
                                            </span>

                                            @if ($transaction->admin_note)
                                                <p class="mt-2 max-w-[200px] text-xs text-gray-500">
                                                    Catatan: {{ $transaction->admin_note }}
                                                </p>
                                            @endif

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center">
                                        <div class="mb-3 text-3xl">▤</div>
                                        <p class="font-semibold">
                                            Belum ada transaksi pembayaran
                                        </p>
                                        <p class="mt-1 text-xs text-gray-400">
                                            Data transaksi akan muncul di sini.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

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

