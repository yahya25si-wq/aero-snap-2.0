<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk — Aero.Snap</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#EAF4FF] text-[#243B53]">

    <main class="flex min-h-screen items-center justify-center px-6 py-12">

        <div class="w-full max-w-md rounded-3xl bg-white p-8 shadow-xl md:p-10">

            <!-- Logo -->
            <div class="mb-8 text-center">
                <a href="/" class="text-3xl font-bold tracking-tight">
                    Aero<span class="text-[#326FA6]">.Snap</span>
                </a>

                <p class="mt-3 text-sm text-[#526A80]">
                    Little moments. Big memories.
                </p>
            </div>

            <!-- Heading -->
            <div class="mb-8 text-center">
                <h1 class="text-2xl font-bold">
                    Selamat datang!
                </h1>

                <p class="mt-2 text-sm text-[#526A80]">
                    Masuk untuk lanjut bikin momen serumu.
                </p>
            </div>

            <!-- Login Form -->
            <form action="/login" method="POST" class="space-y-5">

                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold">
                        Alamat Email
                    </label>

                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        placeholder="Masukkan emailmu" required autocomplete="email"
                        class="w-full rounded-xl border border-[#CFE5FA] px-4 py-3 outline-none transition focus:border-[#326FA6] focus:ring-2 focus:ring-[#CFE5FA]">

                    @error('email')
                        <p class="mt-2 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold">
                        Password
                    </label>

                    <input type="password" id="password" name="password" placeholder="Masukkan passwordmu" required
                        autocomplete="current-password"
                        class="w-full rounded-xl border border-[#CFE5FA] px-4 py-3 outline-none transition focus:border-[#326FA6] focus:ring-2 focus:ring-[#CFE5FA]">

                    @error('password')
                        <p class="mt-2 text-sm text-red-500">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Login Button -->
                <button type="submit"
                    class="w-full rounded-full bg-[#326FA6] py-3 font-semibold text-white transition hover:bg-[#243B53]">
                    Masuk
                </button>

            </form>

            <!-- Link Register -->
            <div class="mt-6 text-center">
                <p class="text-sm text-[#526A80]">
                    Don't have an account?

                    <a href="{{ route('register') }}" class="font-semibold text-[#326FA6] hover:underline">
                        Daftar
                    </a>
                </p>
            </div>


            <!-- Back to Home -->
            <div class="mt-8 text-center">
                <a href="/" class="text-sm font-medium text-[#326FA6] hover:underline">
                    ← Kembali ke Beranda
                </a>
            </div>

        </div>

    </main>

</body>

</html>
