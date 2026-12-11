<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photobooth — Aero.Snap</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#EAF4FF] text-[#243B53]">

    <!-- Navbar -->
    <nav class="flex items-center justify-between px-8 py-5">
        <a href="/" class="text-2xl font-bold">
            Aero.Snap
        </a>

        <a href="/" class="text-sm font-medium transition hover:text-[#326FA6]">
            Back to Home
        </a>
    </nav>


    <main class="mx-auto max-w-5xl px-6 py-12 text-center">

        <!-- Page Heading -->
        <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-[#326FA6]">
            Aero.Snap Photobooth
        </p>

        <h1 class="mb-4 text-4xl font-bold">
            Capture Your Moments
        </h1>

        <p class="mb-10 text-[#52677D]">
            Every little moment deserves to be remembered.
        </p>


        <!-- Photobooth Controls -->
        <div class="mb-6 flex flex-wrap items-center justify-center gap-4">

            <!-- Countdown Timer -->
            <div class="flex items-center gap-2 rounded-2xl border border-[#CFE5FA] bg-white p-2 shadow-sm">

                <span class="px-2 text-sm font-medium text-[#52677D]">
                    Timer
                </span>

                <button type="button" data-countdown="3"
                    class="countdown-button rounded-xl border border-[#326FA6] bg-[#326FA6] px-4 py-2 text-sm font-semibold text-white transition">
                    3s
                </button>

                <button type="button" data-countdown="5"
                    class="countdown-button rounded-xl border border-[#CFE5FA] bg-white px-4 py-2 text-sm font-semibold text-[#326FA6] transition hover:bg-[#EAF4FF]">
                    5s
                </button>

                <button type="button" data-countdown="10"
                    class="countdown-button rounded-xl border border-[#CFE5FA] bg-white px-4 py-2 text-sm font-semibold text-[#326FA6] transition hover:bg-[#EAF4FF]">
                    10s
                </button>

            </div>


            <!-- Kisi Button -->
            <button id="openLayoutPicker" type="button"
                class="flex items-center gap-2 rounded-2xl border border-[#CFE5FA] bg-white px-6 py-3 text-sm font-semibold text-[#326FA6] shadow-sm transition hover:bg-[#EAF4FF]">

                <span class="text-lg">▦</span>
                <span>Kisi</span>

            </button>

        </div>


        <!-- Selected Layout Information -->
        <p class="mb-6 text-sm text-[#7890A8]">
            Selected layout:
            <span id="selectedLayoutLabel" class="font-semibold text-[#326FA6]">
                2 Photos — Horizontal
            </span>
        </p>


        <!-- Camera Preview -->
        <div id="cameraSection"
            class="relative mx-auto flex aspect-video max-w-3xl items-center justify-center overflow-hidden rounded-3xl border-2 border-dashed border-[#8DBCE5] bg-white shadow-sm">

            <!-- Camera Video -->
            <video id="cameraPreview" autoplay playsinline class="hidden h-full w-full object-cover">
            </video>


            <!-- Camera Placeholder -->
            <div id="cameraPlaceholder" class="px-6 text-center">

                <div class="mb-4 text-5xl">
                    📸
                </div>

                <h2 class="mb-2 text-xl font-semibold">
                    Your Camera Preview
                </h2>

                <p class="text-sm text-[#7890A8]">
                    Your camera preview will appear here.
                </p>

            </div>

        </div>


        <!-- Camera Buttons -->
        <div class="mt-8 flex flex-wrap justify-center gap-4">

            <!-- Open Camera -->
            <button id="openCameraButton" type="button"
                class="rounded-full bg-[#326FA6] px-10 py-4 font-semibold text-white transition hover:bg-[#243B53] disabled:cursor-not-allowed disabled:opacity-60">

                Open Camera

            </button>


            <!-- Take Photo -->
            <button id="takePhotoButton" type="button"
                class="rounded-full bg-[#8DBCE5] px-10 py-4 font-semibold text-[#243B53] transition hover:bg-[#CFE5FA] disabled:cursor-not-allowed disabled:opacity-50"
                disabled>

                Take Photo

            </button>

        </div>


        <!-- Latest Photo Result -->
        <!-- Result Page -->
        <section id="photoResult" class="mt-12 hidden">

            <!-- Result Header -->
            <div class="mb-8 text-center">
                <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-[#326FA6]">
                    Aero.Snap Studio
                </p>

                <h2 class="mb-3 text-3xl font-bold text-[#243B53]">
                    Your Moments, Captured.
                </h2>

                <p class="text-sm text-[#7890A8]">
                    Your photos are ready. Make them yours.
                </p>
            </div>

            <!-- Result Content -->
            <div class="mx-auto grid max-w-4xl gap-8 lg:grid-cols-[1fr_280px]">

                <!-- Photo Preview -->
                <div class="rounded-3xl border border-[#CFE5FA] bg-white p-5 shadow-sm">

                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="font-semibold text-[#243B53]">
                            Photo Preview
                        </h3>

                        <span class="rounded-full bg-[#EAF4FF] px-3 py-1 text-xs font-medium text-[#326FA6]">
                            Ready
                        </span>
                    </div>

                    <div class="flex min-h-[300px] items-center justify-center rounded-2xl bg-[#F4F8FC] p-4">

                        <img id="capturedPhoto" class="mx-auto max-h-[650px] max-w-full rounded-xl shadow-md"
                            alt="Your captured photobooth photo">

                    </div>

                </div>


                <!-- Editing Panel -->
                <div class="flex flex-col gap-5 text-left">

                    <!-- Frame -->
                    <div class="rounded-3xl border border-[#CFE5FA] bg-white p-5 shadow-sm">

                        <h3 class="mb-2 font-semibold text-[#243B53]">
                            Frame
                        </h3>

                        <p class="mb-4 text-sm text-[#7890A8]">
                            Choose a frame for your memories.
                        </p>

                        <div class="grid grid-cols-3 gap-3">

                            <button type="button"
                                class="frame-option flex flex-col items-center gap-2 rounded-2xl border-2 border-[#326FA6] bg-[#EAF4FF] p-3 transition"
                                data-frame="none">

                                <span class="text-2xl">◻️</span>
                                <span class="text-xs font-medium">Original</span>

                            </button>

                            <button type="button"
                                class="frame-option flex flex-col items-center gap-2 rounded-2xl border-2 border-transparent bg-[#F4F8FC] p-3 transition hover:border-[#8DBCE5]"
                                data-frame="blue">

                                <span class="text-2xl">🩵</span>
                                <span class="text-xs font-medium">Blue</span>

                            </button>

                            <button type="button"
                                class="frame-option flex flex-col items-center gap-2 rounded-2xl border-2 border-transparent bg-[#F4F8FC] p-3 transition hover:border-[#8DBCE5]"
                                data-frame="white">

                                <span class="text-2xl">🤍</span>
                                <span class="text-xs font-medium">White</span>

                            </button>

                        </div>

                    </div>


                    <!-- Stickers -->
                    <div class="rounded-3xl border border-[#CFE5FA] bg-white p-5 shadow-sm">

                        <h3 class="mb-2 font-semibold text-[#243B53]">
                            Stickers
                        </h3>

                        <p class="mb-4 text-sm text-[#7890A8]">
                            Add something cute to your photo.
                        </p>

                        <div class="grid grid-cols-4 gap-2">

                            <button type="button"
                                class="sticker-option rounded-xl bg-[#F4F8FC] p-3 text-2xl transition hover:bg-[#EAF4FF]"
                                data-sticker="none">
                                ✨
                            </button>

                            <button type="button"
                                class="sticker-option rounded-xl bg-[#F4F8FC] p-3 text-2xl transition hover:bg-[#EAF4FF]"
                                data-sticker="heart">
                                💗
                            </button>

                            <button type="button"
                                class="sticker-option rounded-xl bg-[#F4F8FC] p-3 text-2xl transition hover:bg-[#EAF4FF]"
                                data-sticker="star">
                                ⭐
                            </button>

                            <button type="button"
                                class="sticker-option rounded-xl bg-[#F4F8FC] p-3 text-2xl transition hover:bg-[#EAF4FF]"
                                data-sticker="flower">
                                🌸
                            </button>

                        </div>

                    </div>


                    <!-- Photo Actions -->
                    <div class="flex flex-col gap-3">

                        <button id="downloadPhotoButton" type="button"
                            class="w-full rounded-full bg-[#326FA6] px-8 py-4 font-semibold text-white transition hover:bg-[#243B53]"
                            disabled>

                            Download Photo

                        </button>

                        <button id="takeAnotherPhotoButton" type="button"
                            class="w-full rounded-full border border-[#8DBCE5] bg-white px-8 py-4 font-semibold text-[#326FA6] transition hover:bg-[#EAF4FF]">

                            Take Another Photo

                        </button>

                    </div>

                </div>

            </div>

        </section>


        <!-- Photo Gallery (kept hidden to preserve app.js gallery references) -->
        <section class="hidden mt-16 border-t border-[#CFE5FA] pt-10 text-left">

            <!-- Gallery Header -->
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">

                <div>

                    <p class="mb-2 text-sm font-semibold uppercase tracking-[0.18em] text-[#326FA6]">
                        Your Memories
                    </p>

                    <h2 class="text-3xl font-bold">
                        Captured Gallery
                    </h2>

                </div>


                <!-- Gallery Count -->
                <p id="galleryCount" class="text-sm font-medium text-[#52677D]">
                    0 photos
                </p>

            </div>


            <!-- Gallery Container -->
            <div id="galleryContainer" class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4">
            </div>


            <!-- Privacy Notice -->
            <p class="mt-5 text-center text-xs text-[#7890A8]">
                Your photos stay in this browser session.
                They are not uploaded to our server.
            </p>

        </section>

    </main>



    <!-- ===================================== -->
    <!--             LAYOUT PICKER             -->
    <!-- ===================================== -->

    <div id="layoutPicker" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#243B53]/40 px-4 py-6">

        <!-- Modal Panel -->
        <div class="flex max-h-[85vh] w-full max-w-lg flex-col rounded-3xl bg-white p-6 shadow-2xl">


            <!-- Modal Header -->
            <div class="mb-6 flex items-center justify-between">

                <div>

                    <h2 class="text-xl font-bold text-[#243B53]">
                        Kisi
                    </h2>

                    <p class="mt-1 text-sm text-[#7890A8]">
                        Choose your photo layout
                    </p>

                </div>


                <!-- Close Button -->
                <button id="closeLayoutPicker" type="button" aria-label="Close layout picker"
                    class="flex h-10 w-10 items-center justify-center rounded-full text-xl text-[#7890A8] transition hover:bg-[#EAF4FF]">

                    &times;

                </button>

            </div>



            <!-- Layout Options -->
            <div id="layoutOptions" class="grid grid-cols-3 gap-3 overflow-y-auto pb-2">


                <!-- 2 Photos Horizontal -->
                <button type="button" data-layout="2-horizontal" data-layout-name="2 Photos — Horizontal"
                    class="layout-option rounded-2xl border-2 border-[#326FA6] bg-[#EAF4FF] p-3 transition hover:border-[#326FA6]">

                    <div class="grid aspect-square grid-cols-2 gap-1 rounded-xl bg-[#E5E7EB] p-2">

                        <div class="flex items-center justify-center bg-white p-1">
                            <div class="h-full w-full bg-[#9CA3AF]"></div>
                        </div>

                        <div class="flex items-center justify-center bg-white p-1">
                            <div class="h-full w-full bg-[#9CA3AF]"></div>
                        </div>

                    </div>

                    <p class="mt-2 text-xs font-semibold text-[#243B53]">
                        2 Photos
                    </p>

                    <p class="text-[10px] text-[#7890A8]">
                        Horizontal
                    </p>

                </button>



                <!-- 2 Photos Vertical -->
                <button type="button" data-layout="2-vertical" data-layout-name="2 Photos — Vertical"
                    class="layout-option rounded-2xl border-2 border-transparent bg-white p-3 transition hover:border-[#326FA6]">

                    <div class="flex aspect-square items-center justify-center rounded-xl bg-[#E5E7EB] p-2">

                        <div class="grid h-full w-1/2 grid-rows-2 gap-1">

                            <div class="bg-[#9CA3AF]"></div>
                            <div class="bg-[#9CA3AF]"></div>

                        </div>

                    </div>

                    <p class="mt-2 text-xs font-semibold text-[#243B53]">
                        2 Photos
                    </p>

                    <p class="text-[10px] text-[#7890A8]">
                        Vertical
                    </p>

                </button>



                <!-- 3 Photos Vertical -->
                <button type="button" data-layout="3-vertical" data-layout-name="3 Photos — Vertical"
                    class="layout-option rounded-2xl border-2 border-transparent bg-white p-3 transition hover:border-[#326FA6]">

                    <div class="flex aspect-square items-center justify-center rounded-xl bg-[#E5E7EB] p-2">

                        <div class="grid h-full w-1/2 grid-rows-3 gap-1">

                            <div class="bg-[#9CA3AF]"></div>
                            <div class="bg-[#9CA3AF]"></div>
                            <div class="bg-[#9CA3AF]"></div>

                        </div>

                    </div>

                    <p class="mt-2 text-xs font-semibold text-[#243B53]">
                        3 Photos
                    </p>

                    <p class="text-[10px] text-[#7890A8]">
                        Vertical
                    </p>

                </button>



                <!-- 3 Photos Horizontal -->
                <button type="button" data-layout="3-horizontal" data-layout-name="3 Photos — Horizontal"
                    class="layout-option rounded-2xl border-2 border-transparent bg-white p-3 transition hover:border-[#326FA6]">

                    <div class="flex aspect-square items-center justify-center rounded-xl bg-[#E5E7EB] p-2">

                        <div class="grid h-1/2 w-full grid-cols-3 gap-1">

                            <div class="bg-[#9CA3AF]"></div>
                            <div class="bg-[#9CA3AF]"></div>
                            <div class="bg-[#9CA3AF]"></div>

                        </div>

                    </div>

                    <p class="mt-2 text-xs font-semibold text-[#243B53]">
                        3 Photos
                    </p>

                    <p class="text-[10px] text-[#7890A8]">
                        Horizontal
                    </p>

                </button>



                <!-- 4 Photos Vertical -->
                <button type="button" data-layout="4-vertical" data-layout-name="4 Photos — Vertical Strip"
                    class="layout-option rounded-2xl border-2 border-transparent bg-white p-3 transition hover:border-[#326FA6]">

                    <div class="flex aspect-square items-center justify-center rounded-xl bg-[#E5E7EB] p-2">

                        <div class="grid h-full w-1/2 grid-rows-4 gap-1">

                            <div class="bg-[#9CA3AF]"></div>
                            <div class="bg-[#9CA3AF]"></div>
                            <div class="bg-[#9CA3AF]"></div>
                            <div class="bg-[#9CA3AF]"></div>

                        </div>

                    </div>

                    <p class="mt-2 text-xs font-semibold text-[#243B53]">
                        4 Photos
                    </p>

                    <p class="text-[10px] text-[#7890A8]">
                        Vertical Strip
                    </p>

                </button>



                <!-- 4 Photos Grid -->
                <button type="button" data-layout="4-grid" data-layout-name="4 Photos — 2 × 2"
                    class="layout-option rounded-2xl border-2 border-transparent bg-white p-3 transition hover:border-[#326FA6]">

                    <div class="grid aspect-square grid-cols-2 grid-rows-2 gap-1 rounded-xl bg-[#E5E7EB] p-2">

                        <div class="bg-[#9CA3AF]"></div>
                        <div class="bg-[#9CA3AF]"></div>
                        <div class="bg-[#9CA3AF]"></div>
                        <div class="bg-[#9CA3AF]"></div>

                    </div>

                    <p class="mt-2 text-xs font-semibold text-[#243B53]">
                        4 Photos
                    </p>

                    <p class="text-[10px] text-[#7890A8]">
                        2 × 2
                    </p>

                </button>



                <!-- 4 Photos Horizontal -->
                <button type="button" data-layout="4-horizontal" data-layout-name="4 Photos — Horizontal Strip"
                    class="layout-option rounded-2xl border-2 border-transparent bg-white p-3 transition hover:border-[#326FA6]">

                    <div class="flex aspect-square items-center justify-center rounded-xl bg-[#E5E7EB] p-2">

                        <div class="grid h-1/2 w-full grid-cols-4 gap-1">

                            <div class="bg-[#9CA3AF]"></div>
                            <div class="bg-[#9CA3AF]"></div>
                            <div class="bg-[#9CA3AF]"></div>
                            <div class="bg-[#9CA3AF]"></div>

                        </div>

                    </div>

                    <p class="mt-2 text-xs font-semibold text-[#243B53]">
                        4 Photos
                    </p>

                    <p class="text-[10px] text-[#7890A8]">
                        Horizontal Strip
                    </p>

                </button>



                <!-- 6 Photos Grid -->
                <button type="button" data-layout="6-grid" data-layout-name="6 Photos — 2 × 3"
                    class="layout-option rounded-2xl border-2 border-transparent bg-white p-3 transition hover:border-[#326FA6]">

                    <div class="grid aspect-square grid-cols-2 grid-rows-3 gap-1 rounded-xl bg-[#E5E7EB] p-2">

                        <div class="bg-[#9CA3AF]"></div>
                        <div class="bg-[#9CA3AF]"></div>
                        <div class="bg-[#9CA3AF]"></div>
                        <div class="bg-[#9CA3AF]"></div>
                        <div class="bg-[#9CA3AF]"></div>
                        <div class="bg-[#9CA3AF]"></div>

                    </div>

                    <p class="mt-2 text-xs font-semibold text-[#243B53]">
                        6 Photos
                    </p>

                    <p class="text-[10px] text-[#7890A8]">
                        2 × 3
                    </p>

                </button>



                <!-- 6 Photos Horizontal -->
                <button type="button" data-layout="6-horizontal" data-layout-name="6 Photos — 3 × 2"
                    class="layout-option rounded-2xl border-2 border-transparent bg-white p-3 transition hover:border-[#326FA6]">

                    <div class="grid aspect-square grid-cols-3 grid-rows-2 gap-1 rounded-xl bg-[#E5E7EB] p-2">

                        <div class="bg-[#9CA3AF]"></div>
                        <div class="bg-[#9CA3AF]"></div>
                        <div class="bg-[#9CA3AF]"></div>
                        <div class="bg-[#9CA3AF]"></div>
                        <div class="bg-[#9CA3AF]"></div>
                        <div class="bg-[#9CA3AF]"></div>

                    </div>

                    <p class="mt-2 text-xs font-semibold text-[#243B53]">
                        6 Photos
                    </p>

                    <p class="text-[10px] text-[#7890A8]">
                        3 × 2
                    </p>

                </button>


            </div>


            <!-- Modal Footer -->
            <p class="mt-5 text-center text-xs text-[#7890A8]">
                Select a layout for your photobooth session.
            </p>

        </div>

    </div>


</body>

</html>
