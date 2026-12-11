
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Aero.Snap</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#EAF4FF] text-[#243B53]">

    <main class="flex min-h-screen items-center justify-center px-6 py-12">

        <div class="w-full max-w-md rounded-3xl bg-white p-8 shadow-xl md:p-10">

            <!-- Logo dan Slogan -->
            <div class="mb-8 text-center">
                <a href="/" class="text-3xl font-bold tracking-tight">
                    Aero<span class="text-[#326FA6]">.Snap</span>
                </a>

                <p class="mt-3 text-sm text-[#526A80]">
                    Little moments. Big memories.
                </p>
            </div>

            <!-- Judul Register -->
            <div class="mb-8 text-center">
                <h1 class="text-2xl font-bold">Buat Akunmu</h1>

                <p class="mt-2 text-sm text-[#526A80]">
                    Join Aero.Snap and capture your memories.
                </p>
            </div>

            <!-- Form Register -->
            <form action="/register" method="POST" class="space-y-5">
                @csrf

                <!-- Nama -->
                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold">
                        Nama Lengkap
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkapmu"
                        required
                        autocomplete="name"
                        class="w-full rounded-xl border border-[#CFE5FA] px-4 py-3 outline-none transition focus:border-[#326FA6] focus:ring-2 focus:ring-[#CFE5FA]"
                    >

                    @error('name')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold">
                        Alamat Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan emailmu"
                        required
                        autocomplete="email"
                        class="w-full rounded-xl border border-[#CFE5FA] px-4 py-3 outline-none transition focus:border-[#326FA6] focus:ring-2 focus:ring-[#CFE5FA]"
                    >

                    @error('email')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Buat password"
                        required
                        autocomplete="new-password"
                        class="w-full rounded-xl border border-[#CFE5FA] px-4 py-3 outline-none transition focus:border-[#326FA6] focus:ring-2 focus:ring-[#CFE5FA]"
                    >

                    @error('password')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold">
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi passwordmu"
                        required
                        autocomplete="new-password"
                        class="w-full rounded-xl border border-[#CFE5FA] px-4 py-3 outline-none transition focus:border-[#326FA6] focus:ring-2 focus:ring-[#CFE5FA]"
                    >
                </div>

                <!-- Tombol Register -->
                <button
                    type="submit"
                    class="w-full rounded-full bg-[#326FA6] py-3 font-semibold text-white transition hover:bg-[#243B53]"
                >
                    Buat Akun
                </button>

            </form>

            <!-- Link Login -->
            <div class="mt-8 text-center">
                <p class="text-sm text-[#526A80]">
                    Already have an account?

                    <a href="/login" class="font-semibold text-[#326FA6] hover:underline">
                        Masuk
                    </a>
                </p>
            </div>

            <!-- Kembali ke Home -->
            <div class="mt-4 text-center">
                <a href="/" class="text-sm font-medium text-[#326FA6] hover:underline">
                    ← Kembali ke Beranda
                </a>
            </div>

        </div>

    </main>

</body>
</html>
