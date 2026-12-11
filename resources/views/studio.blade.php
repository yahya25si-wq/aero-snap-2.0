@extends('layouts.app')

@section('title', __('studio.title'))
@section('description', __('studio.description'))
@section('hide_footer', '1')

@section('content')
<div id="studio-root"
     data-catalog-url="{{ route('studio.catalog') }}"
     data-export-url="{{ route('studio.export') }}"
     data-photos-url="{{ url('/studio/photos') }}"
     data-packages-url="{{ route('packages.index') }}"
     data-register-url="{{ route('register') }}"
     data-auth="{{ auth()->check() ? '1' : '0' }}">

    {{-- Loading skeleton --}}
    <div id="studioLoading" class="studio" aria-busy="true" aria-label="{{ __('studio.loading_aria') }}">
        <div class="skeleton h-[32rem]"></div>
        <div class="grid gap-4 lg:grid-cols-2"><div class="skeleton h-96"></div><div class="skeleton h-96"></div></div>
    </div>

    <div id="studioError" hidden class="container-x py-24 text-center">
        <h1 class="font-display text-2xl font-bold">{{ __('studio.error_title') }}</h1>
        <p class="mx-auto mt-2 max-w-md text-body">{{ __('studio.error_text') }}</p>
        <button id="studioRetry" type="button" class="btn btn-primary mt-6">{{ __('studio.error_retry') }}</button>
    </div>

    <div id="studioApp" class="studio" hidden>
        {{-- ============ TOOLS ============ --}}
        <aside class="tools" aria-label="{{ __('studio.tools_aria') }}">
            <div id="toolTabs" class="tool-tabs" role="tablist" aria-label="{{ __('studio.tools') }}">
                @foreach (['layout', 'frame', 'sticker', 'filter', 'adjust', 'text', 'gallery'] as $key)
                    <button type="button" class="tab" role="tab" data-tab="{{ $key }}" aria-selected="false">{{ __('studio.tab_'.$key) }}</button>
                @endforeach
            </div>

            <section class="panel" data-panel="layout" role="tabpanel">
                <h3>{{ __('studio.layout_h') }}</h3>
                <p class="hint">{{ __('studio.layout_hint') }}</p>
                <div id="layoutGrid" class="grid-tiles"></div>
            </section>

            <section class="panel" data-panel="frame" role="tabpanel" hidden>
                <h3>{{ __('studio.frame_h') }}</h3>
                <p class="hint">{{ __('studio.frame_hint') }}</p>
                <div id="frameCats" class="chips"></div>
                <div id="frameGrid" class="grid-tiles"></div>
                <div class="divider"></div>
                <h3>{{ __('studio.frame_custom') }}</h3>
                <div class="colors" style="margin-top:.6rem">
                    <label for="frameBg">{{ __('studio.bg') }} <input id="frameBg" type="color" value="#ffffff"></label>
                    <label for="frameAccent">{{ __('studio.accent') }} <input id="frameAccent" type="color" value="#326fa6"></label>
                </div>
                <div class="field"><label for="frameThickness">{{ __('studio.thickness') }}</label><output>0</output><input id="frameThickness" type="range" min="2" max="40" step="1"></div>
                <div class="field"><label for="gapRange">{{ __('studio.gap') }}</label><output>0</output><input id="gapRange" type="range" min="0" max="60" step="1"></div>
                <div class="field"><label for="padRange">{{ __('studio.pad') }}</label><output>0</output><input id="padRange" type="range" min="0" max="120" step="1"></div>
                <div class="field"><label for="radiusRange">{{ __('studio.radius') }}</label><output>0</output><input id="radiusRange" type="range" min="0" max="60" step="1"></div>
                <button id="frameReset" type="button" class="btn btn-ghost btn-sm">{{ __('studio.frame_reset') }}</button>
            </section>

            <section class="panel" data-panel="sticker" role="tabpanel" hidden>
                <h3>{{ __('studio.sticker_h') }}</h3>
                <p class="hint">{{ __('studio.sticker_hint') }}</p>
                <div id="stickerCats" class="chips"></div>
                <div id="stickerGrid" class="grid-tiles cols-4"></div>
                <div id="stickerActions" class="sticker-bar is-disabled">
                    <button id="stickerFront" type="button" class="btn btn-ghost btn-sm" disabled>{{ __('studio.sticker_front') }}</button>
                    <button id="stickerBack" type="button" class="btn btn-ghost btn-sm" disabled>{{ __('studio.sticker_back') }}</button>
                    <button id="stickerDup" type="button" class="btn btn-ghost btn-sm" disabled>{{ __('studio.sticker_dup') }}</button>
                    <button id="stickerDelete" type="button" class="btn btn-ghost btn-sm" disabled>{{ __('studio.sticker_del') }}</button>
                </div>
            </section>

            <section class="panel" data-panel="filter" role="tabpanel" hidden>
                <h3>{{ __('studio.filter_h') }}</h3>
                <p class="hint">{{ __('studio.filter_hint') }}</p>
                <div id="filterGrid" class="grid-tiles"></div>
            </section>

            <section class="panel" data-panel="adjust" role="tabpanel" hidden>
                <h3>{{ __('studio.color_h') }}</h3>
                <p class="hint">{{ __('studio.color_hint') }}</p>
                @foreach (['b' => 'brightness', 'c' => 'contrast', 's' => 'saturation', 'e' => 'exposure', 't' => 'temperature'] as $k => $label)
                    <div class="field"><label for="adj-{{ $k }}">{{ __('studio.'.$label) }}</label><output>0</output><input id="adj-{{ $k }}" data-adjust="{{ $k }}" type="range" min="-100" max="100" step="1" value="0"></div>
                @endforeach
                <div class="divider"></div>
                <h3>{{ __('studio.photo_h') }}</h3>
                <p class="hint">{{ __('studio.photo_hint') }}</p>
                <div id="slotChips" class="chips"></div>
                <div class="field"><label for="zoomRange">{{ __('studio.zoom') }}</label><output>1</output><input id="zoomRange" type="range" min="1" max="3" step="0.01" value="1"></div>
                <div class="field"><label for="panX">{{ __('studio.pan_x') }}</label><output>0</output><input id="panX" type="range" min="-0.5" max="0.5" step="0.01" value="0"></div>
                <div class="field"><label for="panY">{{ __('studio.pan_y') }}</label><output>0</output><input id="panY" type="range" min="-0.5" max="0.5" step="0.01" value="0"></div>
                <div class="flex flex-wrap gap-2">
                    <button id="rotateBtn" type="button" class="btn btn-ghost btn-sm">{{ __('studio.rotate') }}</button>
                    <button id="flipBtn" type="button" class="btn btn-ghost btn-sm">{{ __('studio.flip') }}</button>
                    <button id="adjustReset" type="button" class="btn btn-ghost btn-sm">{{ __('studio.adjust_reset') }}</button>
                </div>
            </section>

            <section class="panel" data-panel="text" role="tabpanel" hidden>
                <h3>{{ __('studio.text_h') }}</h3>
                <p class="hint">{{ __('studio.text_hint') }}</p>
                <label for="captionInput" class="sr-only">{{ __('studio.caption') }}</label>
                <input id="captionInput" class="text-input" type="text" maxlength="40" placeholder="{{ __('studio.caption_ph') }}">
                <label class="toggle-row" for="dateToggle"><span>{{ __('studio.date_toggle') }}</span><input id="dateToggle" type="checkbox" class="h-5 w-5 accent-[#326FA6]"></label>
            </section>

            <section class="panel" data-panel="gallery" role="tabpanel" hidden>
                <h3>{{ __('studio.gallery_h') }}</h3>
                <p class="hint">{{ __('studio.gallery_hint') }}</p>
                <div class="mb-3 flex items-center gap-2">
                    <label for="galleryDate" class="sr-only">{{ __('studio.gallery_date') }}</label>
                    <input id="galleryDate" type="date" class="text-input" style="flex:1">
                    <button id="galleryClear" type="button" class="btn btn-ghost btn-sm">{{ __('studio.gallery_clear') }}</button>
                </div>
                <ul id="galleryList" class="gal-list"></ul>
                <div id="galleryEmpty" class="empty-state" hidden><strong>{{ __('studio.gallery_empty_t') }}</strong><span>{{ __('studio.gallery_empty_d') }}</span></div>
            </section>
        </aside>

        {{-- ============ STAGE ============ --}}
        <div class="stage">
            <section id="cameraCard" class="card cam-card" aria-label="{{ __('studio.camera') }}">
                <div class="card-head">
                    <h2>{{ __('studio.camera') }} <span id="tierBadge" class="ml-1 rounded-full bg-sky px-2 py-0.5 align-middle text-xs font-semibold text-brand"></span></h2>
                    <div class="seg" role="group" aria-label="{{ __('studio.timer_aria') }}">
                        <button type="button" data-timer="3" aria-pressed="true">3s</button>
                        <button type="button" data-timer="5" aria-pressed="false">5s</button>
                        <button type="button" data-timer="10" aria-pressed="false">10s</button>
                    </div>
                </div>
                <div id="camStage" class="cam-stage">
                    <video id="cameraVideo" class="cam-video is-mirrored" autoplay playsinline muted hidden></video>
                    <div id="cropGuide" class="crop-guide" hidden></div>
                    <div id="cameraIdle" class="cam-idle">
                        <strong>{{ __('studio.idle_t') }}</strong>
                        <p>{{ __('studio.idle_d') }}</p>
                    </div>
                    <span id="liveBadge" class="live-badge" hidden>{{ __('studio.live') }}</span>
                    <span id="sessionProgress" class="session-pill" hidden></span>
                    <div id="countdown" class="countdown" hidden aria-live="assertive"></div>
                    <div id="flash" class="flash"></div>
                </div>
                <div id="cameraError" class="cam-error" hidden role="alert"><strong id="cameraErrorTitle"></strong><span id="cameraErrorText"></span></div>
                <div class="toolbar">
                    <button id="btnStart" type="button" class="btn btn-primary btn-sm">{{ __('studio.start') }}</button>
                    <button id="btnStop" type="button" class="btn btn-ghost btn-sm" hidden>{{ __('studio.stop') }}</button>
                    <button id="btnShoot" type="button" class="btn btn-primary btn-sm" disabled>{{ __('studio.shoot') }}</button>
                    <button id="btnCancel" type="button" class="btn btn-ghost btn-sm" hidden>{{ __('studio.cancel') }}</button>
                    <button id="btnMirror" type="button" class="btn btn-ghost btn-sm" aria-pressed="true">{{ __('studio.mirror') }}</button>
                    <button id="btnSwitch" type="button" class="btn btn-ghost btn-sm" hidden>{{ __('studio.switch') }}</button>
                    <button id="btnFullscreen" type="button" class="btn btn-ghost btn-sm" aria-pressed="false">{{ __('studio.fullscreen') }}</button>
                    <label class="sr-only" for="resSelect">{{ __('studio.res_aria') }}</label>
                    <select id="resSelect" class="select"><option value="auto">{{ __('studio.res_auto') }}</option><option value="720">{{ __('studio.res_720') }}</option><option value="1080">{{ __('studio.res_1080') }}</option><option value="max">{{ __('studio.res_max') }}</option></select>
                    <button id="btnUpload" type="button" class="btn btn-ghost btn-sm">{{ __('studio.upload') }}</button>
                    <input id="fileInput" type="file" accept="image/jpeg,image/png,image/webp" multiple hidden>
                </div>
            </section>

            <section class="card" aria-label="{{ __('studio.preview') }}">
                <div class="card-head">
                    <div>
                        <h2>{{ __('studio.preview') }}</h2>
                        <p class="text-xs text-muted"><span id="layoutLabel"></span> · {{ __('studio.filter_label') }}: <span id="filterLabel"></span></p>
                    </div>
                    <div class="flex gap-1">
                        <button id="btnUndo" type="button" class="btn btn-ghost btn-sm" disabled aria-label="{{ __('studio.undo') }}">{{ __('studio.undo') }}</button>
                        <button id="btnRedo" type="button" class="btn btn-ghost btn-sm" disabled aria-label="{{ __('studio.redo') }}">{{ __('studio.redo') }}</button>
                    </div>
                </div>
                <div id="previewWrap" class="preview-wrap">
                    <canvas id="previewCanvas" role="img" aria-label="{{ __('studio.preview_aria') }}"></canvas>
                    <div id="stickerOverlay" class="overlay" tabindex="0" aria-label="{{ __('studio.sticker_layer') }}">
                        <div id="slotOutline" class="slot-outline" hidden></div>
                        <div id="selBox" class="sel-box" hidden>
                            <span data-handle="rotate" role="img" aria-label="{{ __('studio.h_rotate') }}">↻</span>
                            <span data-handle="resize" role="img" aria-label="{{ __('studio.h_resize') }}">⤡</span>
                            <span data-handle="delete" role="img" aria-label="{{ __('studio.h_delete') }}">×</span>
                        </div>
                    </div>
                </div>
                <p id="progressText" class="empty-note" aria-live="polite"></p>
                <div class="toolbar" style="justify-content:center">
                    <button id="btnRetake" type="button" class="btn btn-ghost btn-sm" disabled>{{ __('studio.retake') }}</button>
                    <button id="btnRetakeAll" type="button" class="btn btn-ghost btn-sm" disabled>{{ __('studio.retake_all') }}</button>
                    <button id="btnExport" type="button" class="btn btn-primary btn-sm" disabled>{{ __('studio.download') }}</button>
                </div>
            </section>
        </div>
    </div>

    {{-- ============ MODALS ============ --}}
    <div id="exportModal" class="modal" hidden role="dialog" aria-modal="true" aria-labelledby="exportTitle">
        <div class="modal-card">
            <h2 id="exportTitle">{{ __('studio.export_title') }}</h2>
            <p>{{ __('studio.export_desc') }}</p>
            <img id="exportPreview" alt="{{ __('studio.export_alt') }}" class="mx-auto my-4 max-h-56 rounded-lg shadow-soft">
            <fieldset class="mb-4"><legend class="mb-2 text-sm font-semibold">{{ __('studio.format') }}</legend>
                <div class="grid grid-cols-2 gap-2">
                    <label class="choice"><input type="radio" name="format" value="png" checked><span class="choice-body"><strong>PNG</strong><small>{{ __('studio.png_hint') }}</small></span></label>
                    <label class="choice"><input type="radio" name="format" value="jpeg"><span class="choice-body"><strong>JPEG</strong><small>{{ __('studio.jpeg_hint') }}</small></span></label>
                </div>
            </fieldset>
            <fieldset class="mb-4"><legend class="mb-2 text-sm font-semibold">{{ __('studio.quality_h') }}</legend><div id="qualityList" class="grid gap-2"></div></fieldset>
            <label id="saveAccountRow" class="toggle-row" for="saveAccount" hidden><span>{{ __('studio.save_account') }}</span><input id="saveAccount" type="checkbox" class="h-5 w-5 accent-[#326FA6]"></label>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" class="btn btn-ghost btn-sm" data-close>{{ __('studio.cancel') }}</button>
                <button id="btnDoExport" type="button" class="btn btn-primary btn-sm" data-autofocus>{{ __('studio.download') }}</button>
            </div>
        </div>
    </div>

    <div id="lockModal" class="modal" hidden role="dialog" aria-modal="true" aria-labelledby="lockTitle">
        <div class="modal-card">
            <h2 id="lockTitle">{{ __('studio.lock_default') }}</h2>
            <p id="lockText"></p>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" class="btn btn-ghost btn-sm" data-close>{{ __('studio.not_now') }}</button>
                <a id="lockCta" class="btn btn-primary btn-sm" href="#" data-autofocus>{{ __('studio.see_plans') }}</a>
            </div>
        </div>
    </div>

    <div id="confirmModal" class="modal" hidden role="alertdialog" aria-modal="true" aria-labelledby="confirmTitle">
        <div class="modal-card">
            <h2 id="confirmTitle"></h2><p id="confirmText"></p>
            <div class="mt-5 flex justify-end gap-2">
                <button type="button" class="btn btn-ghost btn-sm" data-close>{{ __('studio.cancel') }}</button>
                <button id="confirmOk" type="button" class="btn btn-primary btn-sm">{{ __('studio.confirm_ok') }}</button>
            </div>
        </div>
    </div>

    <div id="viewModal" class="modal" hidden role="dialog" aria-modal="true" aria-label="{{ __('studio.view_alt') }}">
        <div class="modal-card" style="width:min(100%,36rem)">
            <img id="viewImg" alt="{{ __('studio.view_alt') }}" class="mx-auto max-h-[70dvh] rounded-lg">
            <p id="viewMeta" class="mt-3 text-center text-sm"></p>
            <div class="mt-4 flex justify-center"><button type="button" class="btn btn-ghost btn-sm" data-close data-autofocus>{{ __('studio.close') }}</button></div>
        </div>
    </div>
</div>
@endsection
