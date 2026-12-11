<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Subscriptions - Aero.Snap</title>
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

                <a href="{{ route('admin.transactions.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-gray-500 transition hover:bg-[#EAF4FF] hover:text-[#326FA6]">
                    <span>▤</span>
                    Transaksi
                </a>

                <!-- SUBSCRIPTIONS AKTIF -->
                <a href="{{ route('admin.subscriptions.index') }}"
                    class="flex items-center gap-3 rounded-xl bg-[#326FA6] px-4 py-3 text-sm font-semibold text-white">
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
                    Aero.Snap / Subscriptions
                </p>

                <h2 class="mt-1 text-2xl font-bold sm:text-3xl">
                    Manajemen Subscriptions
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Pantau paket langganan dan masa aktif pengguna Aero.Snap.
                </p>
            </header>

            <!-- SUBSCRIPTION SUMMARY -->
            <section class="mb-6 grid grid-cols-1 gap-5 md:grid-cols-3">

                <!-- TOTAL -->
                <div class="rounded-2xl border border-[#CFE5FA] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm text-gray-500">Total Subscriptions</p>
                            <h3 class="mt-2 text-3xl font-bold">
                                {{ $totalSubscriptions }}
                            </h3>
                            <p class="mt-1 text-xs text-gray-400">
                                Seluruh data langganan.
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#EAF4FF] text-2xl">
                            ◷
                        </div>
                    </div>
                </div>

                <!-- ACTIVE -->
                <div class="rounded-2xl border border-[#CFE5FA] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm text-gray-500">Subscriptions Aktif</p>
                            <h3 class="mt-2 text-3xl font-bold text-green-600">
                                {{ $activeSubscriptions }}
                            </h3>
                            <p class="mt-1 text-xs text-gray-400">
                                Langganan yang masih berlaku.
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-2xl">
                            ✓
                        </div>
                    </div>
                </div>

                <!-- EXPIRED -->
                <div class="rounded-2xl border border-[#CFE5FA] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm text-gray-500">Tidak Aktif / Kedaluwarsa</p>
                            <h3 class="mt-2 text-3xl font-bold text-gray-500">
                                {{ $expiredSubscriptions }}
                            </h3>
                            <p class="mt-1 text-xs text-gray-400">
                                Langganan yang tidak aktif.
                            </p>
                        </div>

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 text-2xl">
                            —
                        </div>
                    </div>
                </div>

            </section>

            <!-- SUBSCRIPTION TABLE -->
            <section class="overflow-hidden rounded-2xl border border-[#CFE5FA] bg-white shadow-sm">

                <!-- TABLE HEADER -->
                <div class="border-b border-gray-100 p-5 sm:p-6">

                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                        <div>
                            <h3 class="text-lg font-bold">Daftar Subscriptions</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Informasi langganan seluruh pengguna.
                            </p>
                        </div>

                        <!-- SEARCH -->
                        <form action="{{ route('admin.subscriptions.index') }}" method="GET"
                            class="flex w-full gap-2 sm:max-w-md">

                            <input
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Cari nama, email, atau paket..."
                                class="min-w-0 flex-1 rounded-xl border border-[#CFE5FA] bg-[#F7FBFF] px-4 py-2.5 text-sm outline-none transition focus:border-[#326FA6] focus:ring-2 focus:ring-[#326FA6]/10"
                            >

                            <button type="submit"
                                class="rounded-xl bg-[#326FA6] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#245987]">
                                Cari
                            </button>

                            @if ($search !== '')
                                <a href="{{ route('admin.subscriptions.index') }}"
                                    class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-500 transition hover:bg-gray-50">
                                    Reset
                                </a>
                            @endif

                        </form>

                    </div>

                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[950px] text-left text-sm">

                        <thead class="bg-[#EAF4FF] text-xs uppercase tracking-wider text-[#326FA6]">
                            <tr>
                                <th class="px-6 py-4">No.</th>
                                <th class="px-6 py-4">Pengguna</th>
                                <th class="px-6 py-4">Paket</th>
                                <th class="px-6 py-4">ID Transaksi</th>
                                <th class="px-6 py-4">Mulai</th>
                                <th class="px-6 py-4">Berakhir</th>
                                <th class="px-6 py-4">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse ($subscriptions as $subscription)

                                <tr class="transition hover:bg-[#F7FBFF]">

                                    <td class="px-6 py-4 text-gray-400">
                                        {{ $subscriptions->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="font-semibold">
                                            {{ $subscription->user?->name ?? 'Pengguna tidak ditemukan' }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-500">
                                            {{ $subscription->user?->email ?? '—' }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="font-semibold">
                                            {{ $subscription->plan?->name ?? 'Paket tidak ditemukan' }}
                                        </p>

                                        @if ($subscription->plan)
                                            <p class="mt-1 text-xs text-gray-500">
                                                Rp{{ number_format($subscription->plan->price, 0, ',', '.') }}
                                            </p>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-gray-500">
                                        #{{ $subscription->transaction_id ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-500">
                                        {{ $subscription->starts_at?->format('d M Y') ?? '—' }}
                                    </td>

                                    <td class="px-6 py-4 text-gray-500">
                                        {{ $subscription->ends_at?->format('d M Y') ?? 'Tanpa batas' }}
                                    </td>

                                    <td class="px-6 py-4">

                                        @if ($subscription->status === 'active' && (!$subscription->ends_at || $subscription->ends_at->isFuture()))

                                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                                Aktif
                                            </span>

                                        @elseif ($subscription->status === 'active' && $subscription->ends_at?->isPast())

                                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                                Kedaluwarsa
                                            </span>

                                        @else

                                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                                Tidak Aktif
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">

                                        <div class="mb-3 text-3xl">◷</div>

                                        <p class="font-semibold">
                                            @if ($search !== '')
                                                Subscription tidak ditemukan
                                            @else
                                                Belum ada subscription
                                            @endif
                                        </p>

                                        <p class="mt-1 text-xs text-gray-400">
                                            @if ($search !== '')
                                                Coba gunakan kata kunci pencarian lain.
                                            @else
                                                Data langganan akan muncul setelah transaksi disetujui.
                                            @endif
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- PAGINATION -->
                @if ($subscriptions->hasPages() || $subscriptions->total() > 0)

                    <div class="flex flex-col justify-between gap-4 border-t border-gray-100 p-5 sm:flex-row sm:items-center">

                        <p class="text-xs text-gray-500">
                            Menampilkan
                            <span class="font-semibold text-[#326FA6]">{{ $subscriptions->firstItem() ?? 0 }}</span>
                            sampai
                            <span class="font-semibold text-[#326FA6]">{{ $subscriptions->lastItem() ?? 0 }}</span>
                            dari
                            <span class="font-semibold text-[#326FA6]">{{ $subscriptions->total() }}</span>
                            subscriptions
                        </p>

                        <div>
                            {{ $subscriptions->links() }}
                        </div>

                    </div>

                @endif

            </section>

            <!-- FOOTER -->
            <footer class="mt-8 text-center text-xs text-gray-400">
                © {{ date('Y') }} Aero.Snap. Little moments. Big memories.
            </footer>

        </main>

    </div>

</body>
</html>
