<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Paket - Aero.Snap</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#EAF4FF] text-[#243B53]">

    <div class="flex min-h-screen flex-col lg:flex-row">

        <!-- SIDEBAR -->
        <aside class="w-full border-b border-[#CFE5FA] bg-white p-5 lg:min-h-screen lg:w-64 lg:border-b-0 lg:border-r">

            <!-- LOGO -->
            <div class="mb-8 flex items-center gap-3">
                <img src="{{ asset('images/aero-snap-logo.webp.png') }}" alt="Logo Aero.Snap"
                    class="h-14 w-14 shrink-0 object-contain">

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
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-gray-500 transition hover:bg-[#EAF4FF] hover:text-[#326FA6]">
                    <span>▦</span>
                    Overview
                </a>

                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-gray-500 transition hover:bg-[#EAF4FF] hover:text-[#326FA6]">
                    <span>♙</span>
                    Pengguna
                </a>

                <!-- PAKET AKTIF -->
                <a href="{{ route('admin.plans.index') }}"
                    class="flex items-center gap-3 rounded-xl bg-[#326FA6] px-4 py-3 text-sm font-semibold text-white">
                    <span>◇</span>
                    Paket
                </a>

                <a href="{{ route('admin.transactions.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-gray-500 transition hover:bg-[#EAF4FF] hover:text-[#326FA6]">
                    <span>▤</span>
                    Transaksi
                </a>

                <a href="{{ route('admin.subscriptions.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-gray-500 transition hover:bg-[#EAF4FF] hover:text-[#326FA6]">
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
                    <div
                        class="flex h-10 w-10 items-center justify-center rounded-full bg-[#CFE5FA] font-bold text-[#326FA6]">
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
                    Aero.Snap / Paket
                </p>

                <h2 class="mt-1 text-2xl font-bold sm:text-3xl">
                    Manajemen Paket
                </h2>

                <p class="mt-2 text-sm text-gray-500">
                    Kelola paket berlangganan yang tersedia di Aero.Snap.
                </p>
            </header>

            <!-- FLASH MESSAGE -->
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-600">
                    <p class="font-semibold">Ada data yang perlu diperbaiki:</p>
                    <ul class="mt-2 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- SUMMARY -->
            <section class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                <div class="rounded-2xl border border-[#CFE5FA] bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Total Paket</p>
                    <h3 class="mt-3 text-3xl font-bold text-[#326FA6]">
                        {{ $plans->count() }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">Seluruh paket Aero.Snap.</p>
                </div>

                <div class="rounded-2xl border border-[#CFE5FA] bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Paket Aktif</p>
                    <h3 class="mt-3 text-3xl font-bold text-green-600">
                        {{ $plans->where('is_active', true)->count() }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">Paket yang tersedia.</p>
                </div>

                <div class="rounded-2xl border border-[#CFE5FA] bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Paket Nonaktif</p>
                    <h3 class="mt-3 text-3xl font-bold text-gray-400">
                        {{ $plans->where('is_active', false)->count() }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">Paket yang dinonaktifkan.</p>
                </div>

            </section>

            <!-- ADD PLAN FORM -->
            <section id="add-plan-form" class="mb-8 rounded-2xl border border-[#CFE5FA] bg-white p-5 shadow-sm sm:p-6">

                <h3 class="text-lg font-bold">Tambah Paket Baru</h3>
                <p class="mt-1 text-sm text-gray-400">
                    Tambahkan paket berlangganan baru ke Aero.Snap.
                </p>

                <form action="{{ route('admin.plans.store') }}" method="POST" class="mt-6 grid gap-5 md:grid-cols-2">

                    @csrf

                    <div>
                        <label class="mb-2 block text-sm font-semibold">
                            Nama Paket
                        </label>

                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Student"
                            required
                            class="w-full rounded-xl border border-[#CFE5FA] bg-[#F7FBFF] px-4 py-3 outline-none focus:border-[#326FA6]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">
                            Harga (Rupiah)
                        </label>

                        <input type="number" name="price" value="{{ old('price') }}" min="0" step="1"
                            placeholder="Contoh: 20000" required
                            class="w-full rounded-xl border border-[#CFE5FA] bg-[#F7FBFF] px-4 py-3 outline-none focus:border-[#326FA6]">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">
                            Durasi (Hari)
                        </label>

                        <input type="number" name="duration_days" value="{{ old('duration_days') }}" min="1"
                            placeholder="Kosongkan jika selamanya"
                            class="w-full rounded-xl border border-[#CFE5FA] bg-[#F7FBFF] px-4 py-3 outline-none focus:border-[#326FA6]">

                        <p class="mt-1 text-xs text-gray-400">
                            Kosongkan untuk paket tanpa batas waktu.
                        </p>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold">
                            Tingkat akses fitur
                        </label>

                        <select name="tier"
                            class="w-full rounded-xl border border-[#CFE5FA] bg-[#F7FBFF] px-4 py-3 outline-none focus:border-[#326FA6]">

                            @foreach (['free' => 'Gratis', 'pro' => 'Pro', 'premium' => 'Premium'] as $v => $l)
                                <option value="{{ $v }}" @selected(old('tier', 'pro') === $v)>
                                    {{ $l }}
                                </option>
                            @endforeach

                        </select>

                        <p class="mt-1 text-xs text-gray-500">
                            Menentukan bingkai, stiker, filter, dan fitur studio yang terbuka untuk pelanggan paket ini.
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-semibold">
                            Fitur
                        </label>

                        <textarea name="features" rows="4" placeholder="Satu fitur per baris&#10;Contoh: Semua pilihan frame"
                            class="w-full rounded-xl border border-[#CFE5FA] bg-[#F7FBFF] px-4 py-3 outline-none focus:border-[#326FA6]">{{ old('features') }}</textarea>

                        <p class="mt-1 text-xs text-gray-400">
                            Masukkan satu fitur pada setiap baris.
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit"
                            class="rounded-xl bg-[#326FA6] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#245987]">
                            Simpan Paket
                        </button>
                    </div>

                </form>
            </section>

            <!-- EDIT PLAN FORMS -->
            @foreach ($plans as $plan)
                <section id="edit-plan-{{ $plan->id }}"
                    class="mb-6 rounded-2xl border border-[#CFE5FA] bg-white p-5 shadow-sm sm:p-6">

                    <h3 class="text-lg font-bold">
                        Ubah Paket: {{ $plan->name }}
                    </h3>

                    <p class="mt-1 text-sm text-gray-400">
                        Perbarui informasi paket ini.
                    </p>

                    <form action="{{ route('admin.plans.update', $plan->id) }}" method="POST"
                        class="mt-6 grid gap-5 md:grid-cols-2">

                        @csrf
                        @method('PUT')

                        <div>
                            <label class="mb-2 block text-sm font-semibold">
                                Nama Paket
                            </label>

                            <input type="text" name="name" value="{{ $plan->name }}" required
                                class="w-full rounded-xl border border-[#CFE5FA] bg-[#F7FBFF] px-4 py-3 outline-none focus:border-[#326FA6]">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold">
                                Harga (Rupiah)
                            </label>

                            <input type="number" name="price" value="{{ (float) $plan->price }}" min="0"
                                step="1" required
                                class="w-full rounded-xl border border-[#CFE5FA] bg-[#F7FBFF] px-4 py-3 outline-none focus:border-[#326FA6]">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold">
                                Durasi (Hari)
                            </label>

                            <input type="number" name="duration_days" value="{{ $plan->duration_days }}"
                                min="1" placeholder="Kosongkan jika selamanya"
                                class="w-full rounded-xl border border-[#CFE5FA] bg-[#F7FBFF] px-4 py-3 outline-none focus:border-[#326FA6]">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold">
                                Tingkat akses fitur
                            </label>

                            <select name="tier"
                                class="w-full rounded-xl border border-[#CFE5FA] bg-[#F7FBFF] px-4 py-3 outline-none focus:border-[#326FA6]">

                                @foreach (['free' => 'Gratis', 'pro' => 'Pro', 'premium' => 'Premium'] as $v => $l)
                                    <option value="{{ $v }}" @selected($plan->tier === $v)>
                                        {{ $l }}
                                    </option>
                                @endforeach

                            </select>

                            <p class="mt-1 text-xs text-gray-500">
                                Menentukan bingkai, stiker, filter, dan fitur studio yang terbuka untuk pelanggan paket
                                ini.
                            </p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-semibold">
                                Fitur
                            </label>

                            <textarea name="features" rows="4"
                                class="w-full rounded-xl border border-[#CFE5FA] bg-[#F7FBFF] px-4 py-3 outline-none focus:border-[#326FA6]">{{ is_array($plan->features) ? implode("\n", $plan->features) : '' }}</textarea>

                            <p class="mt-1 text-xs text-gray-400">
                                Masukkan satu fitur pada setiap baris.
                            </p>
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit"
                                class="rounded-xl bg-[#326FA6] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#245987]">
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </section>
            @endforeach

            <!-- PLANS TABLE -->
            <section class="overflow-hidden rounded-2xl border border-[#CFE5FA] bg-white shadow-sm">

                <div
                    class="flex flex-col gap-3 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">

                    <div>
                        <h3 class="text-lg font-bold">Semua Paket</h3>
                        <p class="mt-1 text-sm text-gray-400">
                            Daftar paket Aero.Snap.
                        </p>
                    </div>

                    <a href="#add-plan-form"
                        class="inline-block rounded-xl bg-[#326FA6] px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-[#245987]">
                        + Tambah Paket Baru
                    </a>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[850px] text-left text-sm">

                        <thead class="bg-[#EAF4FF] text-xs uppercase tracking-wider text-[#326FA6]">
                            <tr>
                                <th class="px-6 py-4">Paket</th>
                                <th class="px-6 py-4">Harga</th>
                                <th class="px-6 py-4">Durasi</th>
                                <th class="px-6 py-4">Fitur</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Aksi</th>
                                <th class="px-6 py-4">Aksi Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse ($plans as $plan)

                                <tr class="transition hover:bg-[#F7FBFF]">

                                    <td class="whitespace-nowrap px-6 py-5">
                                        <p class="font-semibold">{{ $plan->name }}</p>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-5 font-medium">
                                        Rp{{ number_format((float) $plan->price, 0, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-5 text-gray-500">
                                        {{ $plan->duration_days ? $plan->duration_days . ' days' : 'Forever' }}
                                    </td>

                                    <td class="min-w-64 px-6 py-5">
                                        @if ($plan->features)
                                            <ul class="space-y-1 text-gray-500">
                                                @foreach ($plan->features as $feature)
                                                    <li>• {{ $feature }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="text-gray-400">No features</span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-5">
                                        @if ($plan->is_active)
                                            <span
                                                class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                                Aktif
                                            </span>
                                        @else
                                            <span
                                                class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-500">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-5">
                                        <a href="#edit-plan-{{ $plan->id }}"
                                            class="rounded-lg bg-[#EAF4FF] px-4 py-2 text-xs font-semibold text-[#326FA6] transition hover:bg-[#CFE5FA]">
                                            Ubah
                                        </a>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-5">

                                        <form action="{{ route('admin.plans.toggle', $plan->id) }}" method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                onclick="return confirm('Yakin ingin mengubah status paket ini?')"
                                                class="rounded-lg px-4 py-2 text-xs font-semibold transition
                                                {{ $plan->is_active
                                                    ? 'bg-red-50 text-red-600 hover:bg-red-100'
                                                    : 'bg-green-50 text-green-600 hover:bg-green-100' }}">

                                                {{ $plan->is_active ? 'Deactivate' : 'Activate' }}

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                                        Belum ada paket yang tersedia.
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
