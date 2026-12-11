
/* ==========================================
   AERO.SNAP - CAMERA, TIMER, KISI & PHOTO EDITOR
   Camera and photo editing stay local in the browser.
========================================== */

// ==========================================
// CAMERA ELEMENTS
// ==========================================

const openCameraButton = document.getElementById('openCameraButton');
const cameraPreview = document.getElementById('cameraPreview');
const cameraPlaceholder = document.getElementById('cameraPlaceholder');
const takePhotoButton = document.getElementById('takePhotoButton');

// ==========================================
// PHOTO ELEMENTS
// ==========================================

const photoResult = document.getElementById('photoResult');
const capturedPhoto = document.getElementById('capturedPhoto');
const downloadPhotoButton = document.getElementById('downloadPhotoButton');
const takeAnotherPhotoButton = document.getElementById('takeAnotherPhotoButton');

// ==========================================
// GALLERY ELEMENTS
// ==========================================

const galleryContainer = document.getElementById('galleryContainer');
const galleryCount = document.getElementById('galleryCount');

// ==========================================
// TIMER ELEMENTS
// ==========================================

const countdownButtons = document.querySelectorAll('.countdown-button');

// ==========================================
// KISI / LAYOUT ELEMENTS
// ==========================================

const openLayoutPicker = document.getElementById('openLayoutPicker');
const closeLayoutPicker = document.getElementById('closeLayoutPicker');
const layoutPicker = document.getElementById('layoutPicker');

const layoutOptions = document.querySelectorAll('.layout-option');
const selectedLayoutLabel = document.getElementById('selectedLayoutLabel');

// ==========================================
// EDITOR ELEMENTS
// ==========================================

const frameOptions = document.querySelectorAll('.frame-option');
const stickerOptions = document.querySelectorAll('.sticker-option');

// ==========================================
// APP STATE
// ==========================================

let cameraStream = null;
let latestPhotoUrl = null;
let photoNumber = 0;

const capturedPhotos = [];

// Countdown state
let selectedCountdown = 3;
let countdownRunning = false;

// Layout state
let selectedLayout = '2-horizontal';
let selectedLayoutName = '2 Photos — Horizontal';

let sessionPhotos = [];
let isPhotoSessionActive = false;
let currentPhotoIndex = 0;

// Photo editor state
let selectedFrame = 'none';
let selectedStickerTool = 'none';
let photoStickers = [];
let activeStickerId = null;
let stickerIdCounter = 0;

let stickerOverlay = null;
let frameOverlay = null;
let stickerOverlayWrapper = null;
let editorResizeObserver = null;

// ==========================================
// LAYOUT CONFIGURATION
// ==========================================

const layoutConfigurations = {
    '2-horizontal': { count: 2, columns: 2, rows: 1 },
    '2-vertical': { count: 2, columns: 1, rows: 2 },
    '3-vertical': { count: 3, columns: 1, rows: 3 },
    '3-horizontal': { count: 3, columns: 3, rows: 1 },
    '4-vertical': { count: 4, columns: 1, rows: 4 },
    '4-grid': { count: 4, columns: 2, rows: 2 },
    '4-horizontal': { count: 4, columns: 4, rows: 1 },
    '6-grid': { count: 6, columns: 2, rows: 3 },
    '6-horizontal': { count: 6, columns: 3, rows: 2 }
};

// ==========================================
// UTILITIES
// ==========================================

function downloadPhoto(photoUrl, fileName) {
    const link = document.createElement('a');

    link.href = photoUrl;
    link.download = fileName;

    document.body.appendChild(link);
    link.click();
    link.remove();
}

function wait(ms) {
    return new Promise((resolve) => setTimeout(resolve, ms));
}

function clamp(value, min, max) {
    return Math.min(Math.max(value, min), max);
}

function createImageFromUrl(url) {
    return new Promise((resolve, reject) => {
        const image = new Image();

        image.onload = () => resolve(image);

        image.onerror = () => reject(
            new Error('Foto gagal dimuat untuk proses edit.')
        );

        image.src = url;
    });
}

// ==========================================
// CAMERA
// ==========================================

async function openCamera() {
    if (cameraStream) return;

    if (!navigator.mediaDevices?.getUserMedia) {
        alert('Browser ini tidak mendukung akses kamera.');
        return;
    }

    try {
        cameraStream = await navigator.mediaDevices.getUserMedia({
            video: {
                facingMode: 'user',
                width: { ideal: 1280 },
                height: { ideal: 720 }
            },
            audio: false
        });

        cameraPreview.srcObject = cameraStream;
        cameraPreview.style.display = 'block';

        if (cameraPlaceholder) {
            cameraPlaceholder.style.display = 'none';
        }

        await cameraPreview.play();

        if (takePhotoButton) {
            takePhotoButton.disabled = false;
        }

        console.log('Kamera berhasil dibuka.');

    } catch (error) {
        console.error('Gagal membuka kamera:', error);

        alert(
            'Kamera tidak dapat dibuka. Pastikan browser memiliki izin akses kamera.'
        );
    }
}

if (openCameraButton) {
    openCameraButton.addEventListener('click', openCamera);
}

function stopCamera() {
    if (!cameraStream) return;

    cameraStream.getTracks().forEach((track) => track.stop());

    cameraStream = null;

    if (cameraPreview) {
        cameraPreview.srcObject = null;
    }

    console.log('Kamera dihentikan.');
}

// ==========================================
// COUNTDOWN OVERLAY
// ==========================================

let countdownOverlay = null;

function createCountdownOverlay() {
    if (countdownOverlay) return countdownOverlay;

    const cameraContainer = cameraPreview?.parentElement;

    if (!cameraContainer) return null;

    cameraContainer.style.position = 'relative';

    countdownOverlay = document.createElement('div');
    countdownOverlay.id = 'countdownOverlay';

    countdownOverlay.style.cssText = `
        position:absolute;
        inset:0;
        display:none;
        align-items:center;
        justify-content:center;
        z-index:50;
        background:rgba(36,59,83,.15);
        pointer-events:none;
    `;

    const countdownText = document.createElement('div');
    countdownText.id = 'countdownText';

    countdownText.style.cssText = `
        font-size:clamp(60px,15vw,120px);
        font-weight:800;
        color:white;
        text-shadow:0 4px 20px rgba(0,0,0,.25);
        line-height:1;
    `;

    countdownOverlay.appendChild(countdownText);
    cameraContainer.appendChild(countdownOverlay);

    return countdownOverlay;
}

// ==========================================
// COUNTDOWN
// ==========================================

async function runCountdown(seconds) {
    countdownRunning = true;

    const overlay = createCountdownOverlay();

    if (!overlay) {
        countdownRunning = false;
        return;
    }

    const countdownText = document.getElementById('countdownText');

    overlay.style.display = 'flex';

    for (let i = seconds; i > 0; i--) {
        countdownText.textContent = i;
        await wait(1000);
    }

    countdownText.textContent = '📸';

    await wait(300);

    overlay.style.display = 'none';
    countdownRunning = false;
}

// ==========================================
// TIMER BUTTONS
// ==========================================

function updateCountdownButtons() {
    countdownButtons.forEach((button) => {
        const selected =
            Number(button.dataset.countdown) === selectedCountdown;

        button.classList.toggle('bg-[#326FA6]', selected);
        button.classList.toggle('text-white', selected);
        button.classList.toggle('border-[#326FA6]', selected);

        button.classList.toggle('bg-white', !selected);
        button.classList.toggle('text-[#326FA6]', !selected);
        button.classList.toggle('border-[#CFE5FA]', !selected);
    });
}

countdownButtons.forEach((button) => {
    button.addEventListener('click', () => {
        if (countdownRunning || isPhotoSessionActive) return;

        selectedCountdown = Number(button.dataset.countdown);

        updateCountdownButtons();

        console.log(`Timer dipilih: ${selectedCountdown} detik`);
    });
});

// ==========================================
// KISI / LAYOUT PICKER
// ==========================================

if (openLayoutPicker && layoutPicker) {
    openLayoutPicker.addEventListener('click', () => {
        if (isPhotoSessionActive) return;

        layoutPicker.classList.remove('hidden');
        layoutPicker.classList.add('flex');
    });
}

function closeKisiPanel() {
    if (!layoutPicker) return;

    layoutPicker.classList.add('hidden');
    layoutPicker.classList.remove('flex');
}

if (closeLayoutPicker) {
    closeLayoutPicker.addEventListener('click', closeKisiPanel);
}

if (layoutPicker) {
    layoutPicker.addEventListener('click', (event) => {
        if (event.target === layoutPicker) {
            closeKisiPanel();
        }
    });
}

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeKisiPanel();
    }
});

// ==========================================
// LAYOUT SELECTION
// ==========================================

layoutOptions.forEach((button) => {
    button.addEventListener('click', () => {
        if (isPhotoSessionActive) return;

        selectedLayout = button.dataset.layout;
        selectedLayoutName = button.dataset.layoutName;

        layoutOptions.forEach((option) => {
            const active = option === button;

            option.classList.toggle('border-[#326FA6]', active);
            option.classList.toggle('border-transparent', !active);

            option.classList.toggle('bg-[#EAF4FF]', active);
            option.classList.toggle('bg-white', !active);
        });

        if (selectedLayoutLabel) {
            selectedLayoutLabel.textContent = selectedLayoutName;
        }

        closeKisiPanel();

        console.log('Layout dipilih:', selectedLayout);
    });
});

// ==========================================
// CAPTURE CAMERA IMAGE
// ==========================================

function captureCameraImage() {
    if (!cameraStream || !cameraPreview.videoWidth) return null;

    const canvas = document.createElement('canvas');

    canvas.width = cameraPreview.videoWidth;
    canvas.height = cameraPreview.videoHeight;

    const ctx = canvas.getContext('2d');

    // Mirror camera for natural selfie
    ctx.translate(canvas.width, 0);
    ctx.scale(-1, 1);

    ctx.drawImage(
        cameraPreview,
        0,
        0,
        canvas.width,
        canvas.height
    );

    return canvas;
}

// ==========================================
// CANVAS TO BLOB URL
// ==========================================

function canvasToBlobUrl(canvas) {
    return new Promise((resolve, reject) => {
        canvas.toBlob((blob) => {
            if (!blob) {
                reject(new Error('Gagal membuat foto.'));
                return;
            }

            resolve(URL.createObjectURL(blob));
        }, 'image/png');
    });
}

// ==========================================
// GALLERY
// ==========================================

function updateGalleryCount() {
    if (galleryCount) {
        galleryCount.textContent = capturedPhotos.length;
    }
}

function addPhotoToGallery(photoUrl) {
    photoNumber++;

    capturedPhotos.unshift({
        id: photoNumber,
        url: photoUrl,
        name: `aerosnap-${photoNumber}.png`
    });

    renderGallery();
}

function renderGallery() {
    if (!galleryContainer) {
        updateGalleryCount();
        return;
    }

    galleryContainer.innerHTML = '';

    capturedPhotos.forEach((photo) => {
        const wrapper = document.createElement('div');

        wrapper.className = `
            relative group overflow-hidden rounded-2xl
            bg-[#EAF4FF] border border-[#CFE5FA]
        `;

        const image = document.createElement('img');

        image.src = photo.url;
        image.alt = 'Aero.Snap photo';

        image.className = 'w-full aspect-square object-cover';

        const downloadButton = document.createElement('button');

        downloadButton.textContent = 'Download';

        downloadButton.className = `
            absolute bottom-2 left-2 right-2
            rounded-xl bg-[#326FA6] text-white py-2
            text-sm font-semibold opacity-0
            group-hover:opacity-100 transition
        `;

        downloadButton.addEventListener('click', () => {
            downloadPhoto(photo.url, photo.name);
        });

        const deleteButton = document.createElement('button');

        deleteButton.textContent = '×';

        deleteButton.className = `
            absolute top-2 right-2 w-8 h-8 rounded-full
            bg-white text-[#243B53] flex items-center
            justify-center shadow
        `;

        deleteButton.addEventListener('click', () => {
            deletePhoto(photo.id);
        });

        wrapper.append(image, downloadButton, deleteButton);
        galleryContainer.appendChild(wrapper);
    });

    updateGalleryCount();
}

function deletePhoto(photoId) {
    const index = capturedPhotos.findIndex(
        (photo) => photo.id === photoId
    );

    if (index < 0) return;

    URL.revokeObjectURL(capturedPhotos[index].url);

    capturedPhotos.splice(index, 1);

    renderGallery();
}

// ==========================================
// RESULT & EDITOR OVERLAY
// ==========================================

function showPhotoResult(photoUrl) {
    latestPhotoUrl = photoUrl;

    if (capturedPhoto) {
        capturedPhoto.src = photoUrl;
    }

    if (photoResult) {
        photoResult.classList.remove('hidden');
    }

    resetEditorForNewPhoto();

    ensureStickerOverlay();
    syncStickerOverlay();

    if (downloadPhotoButton) {
        downloadPhotoButton.disabled = false;
    }
}

function resetEditorForNewPhoto() {
    selectedFrame = 'none';
    selectedStickerTool = 'none';

    photoStickers = [];
    activeStickerId = null;

    frameOptions.forEach((button) => {
        const active = button.dataset.frame === 'none';

        button.classList.toggle('border-[#326FA6]', active);
        button.classList.toggle('bg-[#EAF4FF]', active);
        button.classList.toggle('border-transparent', !active);
    });

    stickerOptions.forEach((button) => {
        button.classList.remove(
            'ring-2',
            'ring-[#326FA6]',
            'bg-[#EAF4FF]'
        );
    });
}

// Make the photo preview wrapper a positioning context
function ensureStickerOverlay() {
    if (!capturedPhoto || !capturedPhoto.parentElement) return;

    stickerOverlayWrapper = capturedPhoto.parentElement;

    stickerOverlayWrapper.style.position = 'relative';

    if (!frameOverlay) {
        frameOverlay = document.createElement('div');

        frameOverlay.id = 'aeroFrameOverlay';

        frameOverlay.style.cssText = `
            position:absolute;
            pointer-events:none;
            z-index:9;
            box-sizing:border-box;
        `;

        stickerOverlayWrapper.appendChild(frameOverlay);
    }

    if (!stickerOverlay) {
        stickerOverlay = document.createElement('div');

        stickerOverlay.id = 'aeroStickerOverlay';

        stickerOverlay.style.cssText = `
            position:absolute;
            inset:0;
            pointer-events:none;
            z-index:10;
            overflow:visible;
        `;

        stickerOverlayWrapper.appendChild(stickerOverlay);
    }

    if (editorResizeObserver) {
        editorResizeObserver.disconnect();
    }

    if ('ResizeObserver' in window) {
        editorResizeObserver = new ResizeObserver(syncStickerOverlay);
        editorResizeObserver.observe(capturedPhoto);
    }

    capturedPhoto.onload = syncStickerOverlay;

    syncStickerOverlay();
}

function syncStickerOverlay() {
    if (
        !capturedPhoto ||
        !stickerOverlay ||
        !stickerOverlayWrapper
    ) {
        return;
    }

    const photoRect = capturedPhoto.getBoundingClientRect();
    const wrapperRect = stickerOverlayWrapper.getBoundingClientRect();

    stickerOverlay.style.left =
        `${photoRect.left - wrapperRect.left}px`;

    stickerOverlay.style.top =
        `${photoRect.top - wrapperRect.top}px`;

    stickerOverlay.style.width = `${photoRect.width}px`;
    stickerOverlay.style.height = `${photoRect.height}px`;

    stickerOverlay.style.pointerEvents = 'none';

    if (frameOverlay) {
        frameOverlay.style.left =
            `${photoRect.left - wrapperRect.left}px`;

        frameOverlay.style.top =
            `${photoRect.top - wrapperRect.top}px`;

        frameOverlay.style.width = `${photoRect.width}px`;
        frameOverlay.style.height = `${photoRect.height}px`;

        const frameBorder = Math.max(
            5,
            Math.min(photoRect.width, photoRect.height) * 0.035
        );

        if (selectedFrame === 'blue') {
            frameOverlay.style.border =
                `${frameBorder}px solid #CFE5FA`;

            frameOverlay.style.outline =
                `${Math.max(1, frameBorder * 0.18)}px solid #326FA6`;

            frameOverlay.style.outlineOffset =
                `-${frameBorder * 0.6}px`;

        } else if (selectedFrame === 'white') {
            frameOverlay.style.border =
                `${frameBorder}px solid white`;

            frameOverlay.style.outline = 'none';
            frameOverlay.style.outlineOffset = '0';

        } else {
            frameOverlay.style.border = 'none';
            frameOverlay.style.outline = 'none';
            frameOverlay.style.outlineOffset = '0';
        }
    }

    renderStickerOverlay();
}

// ==========================================
// RENDER STICKERS
// ==========================================

function renderStickerOverlay() {
    if (!stickerOverlay) return;

    stickerOverlay.innerHTML = '';

    photoStickers.forEach((sticker) => {
        const item = document.createElement('div');

        item.dataset.stickerId = sticker.id;
        item.textContent = sticker.emoji;

        // Rotation is applied to the sticker preview.
        item.style.cssText = `
            position:absolute;
            left:${sticker.x * 100}%;
            top:${sticker.y * 100}%;
            transform:translate(-50%,-50%) rotate(${sticker.rotation || 0}deg);
            font-size:${sticker.size}px;
            line-height:1;
            cursor:grab;
            user-select:none;
            touch-action:none;
            pointer-events:auto;
            filter:drop-shadow(0 2px 2px rgba(0,0,0,.12));
        `;

        if (sticker.id === activeStickerId) {
            item.style.outline = '2px dashed #326FA6';
            item.style.outlineOffset = '5px';
            item.style.borderRadius = '6px';
        }

        item.addEventListener('pointerdown', (event) => {
            beginStickerDrag(event, sticker.id);
        });

        // Controls appear on the active sticker.
        if (sticker.id === activeStickerId) {

            // DELETE CONTROL
            const deleteControl = document.createElement('button');

            deleteControl.type = 'button';
            deleteControl.textContent = '×';
            deleteControl.title = 'Remove sticker';

            deleteControl.style.cssText = `
                position:absolute;
                top:-22px;
                right:-22px;
                width:24px;
                height:24px;
                border:0;
                border-radius:50%;
                background:#fff;
                color:#243B53;
                box-shadow:0 1px 5px rgba(0,0,0,.18);
                cursor:pointer;
                font:16px sans-serif;
                pointer-events:auto;
            `;

            deleteControl.addEventListener('pointerdown', (event) => {
                event.stopPropagation();
            });

            deleteControl.addEventListener('click', (event) => {
                event.stopPropagation();
                removeSticker(sticker.id);
            });

            item.appendChild(deleteControl);

            // RESIZE CONTROL
            const resizeControl = document.createElement('button');

            resizeControl.type = 'button';
            resizeControl.textContent = '↗';
            resizeControl.title = 'Resize sticker';

            resizeControl.style.cssText = `
                position:absolute;
                bottom:-22px;
                right:-22px;
                width:24px;
                height:24px;
                border:0;
                border-radius:50%;
                background:#326FA6;
                color:white;
                box-shadow:0 1px 5px rgba(0,0,0,.18);
                cursor:nwse-resize;
                font:14px sans-serif;
                pointer-events:auto;
            `;

            resizeControl.addEventListener('pointerdown', (event) => {
                beginStickerResize(event, sticker.id);
            });

            item.appendChild(resizeControl);

            // ROTATE CONTROL (360°)
            const rotateControl = document.createElement('button');

            rotateControl.type = 'button';
            rotateControl.textContent = '⟳';
            rotateControl.title = 'Rotate sticker 360°';

            rotateControl.style.cssText = `
                position:absolute;
                top:-48px;
                left:50%;
                transform:translateX(-50%);
                width:28px;
                height:28px;
                border:0;
                border-radius:50%;
                background:#EAF4FF;
                color:#326FA6;
                box-shadow:0 1px 5px rgba(0,0,0,.18);
                cursor:grab;
                font:18px sans-serif;
                display:flex;
                align-items:center;
                justify-content:center;
                pointer-events:auto;
            `;

            rotateControl.addEventListener('pointerdown', (event) => {
                beginStickerRotate(event, sticker.id);
            });

            item.appendChild(rotateControl);
        }

        stickerOverlay.appendChild(item);
    });
}

// ==========================================
// STICKER DRAG / RESIZE / ROTATE
// ==========================================

function getStickerById(id) {
    return photoStickers.find((sticker) => sticker.id === id);
}

// DRAG STICKER
function beginStickerDrag(event, id) {
    if (event.target.closest('button')) return;

    const sticker = getStickerById(id);

    if (!sticker || !stickerOverlay) return;

    event.preventDefault();

    activeStickerId = id;

    const overlayRect = stickerOverlay.getBoundingClientRect();

    const startX = event.clientX;
    const startY = event.clientY;

    const startStickerX = sticker.x;
    const startStickerY = sticker.y;

    renderStickerOverlay();

    const move = (moveEvent) => {
        const dx =
            (moveEvent.clientX - startX) / overlayRect.width;

        const dy =
            (moveEvent.clientY - startY) / overlayRect.height;

        sticker.x = clamp(startStickerX + dx, 0, 1);
        sticker.y = clamp(startStickerY + dy, 0, 1);

        renderStickerOverlay();
    };

    const end = () => {
        window.removeEventListener('pointermove', move);
        window.removeEventListener('pointerup', end);
        window.removeEventListener('pointercancel', end);
    };

    window.addEventListener('pointermove', move);
    window.addEventListener('pointerup', end);
    window.addEventListener('pointercancel', end);
}

// RESIZE STICKER
function beginStickerResize(event, id) {
    event.preventDefault();
    event.stopPropagation();

    const sticker = getStickerById(id);

    if (!sticker) return;

    activeStickerId = id;

    const startX = event.clientX;
    const startSize = sticker.size;

    const move = (moveEvent) => {
        const distance = moveEvent.clientX - startX;

        sticker.size = clamp(startSize + distance, 20, 180);

        renderStickerOverlay();
    };

    const end = () => {
        window.removeEventListener('pointermove', move);
        window.removeEventListener('pointerup', end);
        window.removeEventListener('pointercancel', end);
    };

    window.addEventListener('pointermove', move);
    window.addEventListener('pointerup', end);
    window.addEventListener('pointercancel', end);
}

// ROTATE STICKER 360°
function beginStickerRotate(event, id) {
    event.preventDefault();
    event.stopPropagation();

    const sticker = getStickerById(id);

    if (!sticker || !stickerOverlay) return;

    activeStickerId = id;

    const overlayRect = stickerOverlay.getBoundingClientRect();

    // Sticker center position
    const centerX = overlayRect.left + (sticker.x * overlayRect.width);
    const centerY = overlayRect.top + (sticker.y * overlayRect.height);

    // Initial pointer angle
    const startAngle = Math.atan2(
        event.clientY - centerY,
        event.clientX - centerX
    ) * (180 / Math.PI);

    const startRotation = sticker.rotation || 0;

    const move = (moveEvent) => {
        const currentAngle = Math.atan2(
            moveEvent.clientY - centerY,
            moveEvent.clientX - centerX
        ) * (180 / Math.PI);

        let angleDifference = currentAngle - startAngle;

        // Prevent sudden jumps when crossing -180° / 180°
        if (angleDifference > 180) angleDifference -= 360;
        if (angleDifference < -180) angleDifference += 360;

        sticker.rotation = startRotation + angleDifference;

        renderStickerOverlay();
    };

    const end = () => {
        window.removeEventListener('pointermove', move);
        window.removeEventListener('pointerup', end);
        window.removeEventListener('pointercancel', end);
    };

    window.addEventListener('pointermove', move);
    window.addEventListener('pointerup', end);
    window.addEventListener('pointercancel', end);
}

// DELETE STICKER
function removeSticker(id) {
    photoStickers = photoStickers.filter(
        (sticker) => sticker.id !== id
    );

    if (activeStickerId === id) {
        activeStickerId = null;
    }

    renderStickerOverlay();
}

// ==========================================
// FRAME OPTIONS
// ==========================================

function updateFrameSelection() {
    frameOptions.forEach((button) => {
        const active = button.dataset.frame === selectedFrame;

        button.classList.toggle('border-[#326FA6]', active);
        button.classList.toggle('bg-[#EAF4FF]', active);
        button.classList.toggle('border-transparent', !active);
    });
}

frameOptions.forEach((button) => {
    button.addEventListener('click', () => {
        selectedFrame = button.dataset.frame || 'none';

        updateFrameSelection();
        syncStickerOverlay();

        console.log('Frame dipilih:', selectedFrame);
    });
});

// ==========================================
// STICKER OPTIONS
// ==========================================

const stickerEmojiMap = {
    sparkle: '✨',
    heart: '💗',
    star: '⭐',
    flower: '🌸'
};

stickerOptions.forEach((button) => {
    button.addEventListener('click', () => {
        const stickerKey = button.dataset.sticker || 'none';

        selectedStickerTool = stickerKey;

        stickerOptions.forEach((option) => {
            const active = option === button;

            option.classList.toggle('ring-2', active);
            option.classList.toggle('ring-[#326FA6]', active);
            option.classList.toggle('bg-[#EAF4FF]', active);
        });

        // "none" currently acts as sparkle based on existing Blade markup.
        const actualStickerKey =
            stickerKey === 'none' ? 'sparkle' : stickerKey;

        // Add one sticker at the center of the photo.
        const newSticker = {
            id: ++stickerIdCounter,
            key: actualStickerKey,
            emoji: stickerEmojiMap[actualStickerKey] || '✨',
            x: 0.5,
            y: 0.5,
            size: 48,
            rotation: 0
        };

        photoStickers.push(newSticker);

        activeStickerId = newSticker.id;

        ensureStickerOverlay();
        renderStickerOverlay();
    });
});

// Clicking empty overlay deselects sticker
if (capturedPhoto?.parentElement) {
    capturedPhoto.parentElement.addEventListener('pointerdown', (event) => {
        if (event.target === stickerOverlay) {
            activeStickerId = null;
            renderStickerOverlay();
        }
    });
}

// ==========================================
// DRAW FRAME ON EXPORT CANVAS
// ==========================================

function drawSelectedFrame(ctx, width, height) {
    if (selectedFrame === 'none') return;

    const frameWidth = Math.max(
        14,
        Math.round(Math.min(width, height) * 0.035)
    );

    if (selectedFrame === 'blue') {
        ctx.fillStyle = '#CFE5FA';
        ctx.fillRect(0, 0, width, height);

        ctx.fillStyle = '#326FA6';

        ctx.fillRect(
            frameWidth,
            frameWidth,
            width - frameWidth * 2,
            height - frameWidth * 2
        );

        ctx.globalCompositeOperation = 'destination-out';

        ctx.fillRect(
            frameWidth * 2,
            frameWidth * 2,
            width - frameWidth * 4,
            height - frameWidth * 4
        );

        ctx.globalCompositeOperation = 'source-over';

    } else if (selectedFrame === 'white') {
        ctx.strokeStyle = '#FFFFFF';
        ctx.lineWidth = frameWidth;

        ctx.strokeRect(
            frameWidth / 2,
            frameWidth / 2,
            width - frameWidth,
            height - frameWidth
        );
    }
}

// Frame painter
function drawFrameBorder(ctx, width, height) {
    if (selectedFrame === 'none') return;

    const border = Math.max(
        12,
        Math.round(Math.min(width, height) * 0.035)
    );

    ctx.save();

    if (selectedFrame === 'blue') {
        ctx.fillStyle = '#CFE5FA';

        ctx.fillRect(0, 0, width, border);
        ctx.fillRect(0, height - border, width, border);
        ctx.fillRect(0, 0, border, height);
        ctx.fillRect(width - border, 0, border, height);

        // Slim inner accent line
        ctx.strokeStyle = '#326FA6';
        ctx.lineWidth = Math.max(3, Math.round(border * 0.18));

        ctx.strokeRect(
            border * 0.6,
            border * 0.6,
            width - border * 1.2,
            height - border * 1.2
        );

    } else if (selectedFrame === 'white') {
        ctx.strokeStyle = '#FFFFFF';
        ctx.lineWidth = border;

        ctx.strokeRect(
            border / 2,
            border / 2,
            width - border,
            height - border
        );
    }

    ctx.restore();
}

// ==========================================
// EXPORT DECORATED PHOTO
// ==========================================

async function createDecoratedPhotoCanvas() {
    if (!latestPhotoUrl) {
        throw new Error('Foto hasil belum tersedia.');
    }

    const image = await createImageFromUrl(latestPhotoUrl);

    const canvas = document.createElement('canvas');

    canvas.width = image.naturalWidth || image.width;
    canvas.height = image.naturalHeight || image.height;

    const ctx = canvas.getContext('2d');

    // Draw original composed photo
    ctx.drawImage(
        image,
        0,
        0,
        canvas.width,
        canvas.height
    );

    // Draw selected frame
    drawFrameBorder(ctx, canvas.width, canvas.height);

    // Draw stickers with position, size and rotation
    photoStickers.forEach((sticker) => {
        const x = sticker.x * canvas.width;
        const y = sticker.y * canvas.height;

        const previewWidth =
            capturedPhoto?.clientWidth || canvas.width;

        const fontSize =
            sticker.size * (canvas.width / previewWidth);

        ctx.save();

        // Move origin to sticker position
        ctx.translate(x, y);

        // Apply sticker rotation
        ctx.rotate((sticker.rotation || 0) * Math.PI / 180);

        ctx.font = `
            ${fontSize}px
            "Apple Color Emoji",
            "Segoe UI Emoji",
            "Noto Color Emoji",
            sans-serif
        `;

        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';

        ctx.shadowColor = 'rgba(0,0,0,0.15)';
        ctx.shadowBlur = Math.max(2, fontSize * 0.06);
        ctx.shadowOffsetY = Math.max(1, fontSize * 0.03);

        ctx.fillText(
            sticker.emoji,
            0,
            0
        );

        ctx.restore();
    });

    return canvas;
}

// ==========================================
// DOWNLOAD DECORATED RESULT
// ==========================================

if (downloadPhotoButton) {
    downloadPhotoButton.addEventListener('click', async () => {
        if (!latestPhotoUrl) return;

        const originalLabel = downloadPhotoButton.textContent;

        downloadPhotoButton.disabled = true;
        downloadPhotoButton.textContent = 'Preparing photo...';

        try {
            const decoratedCanvas =
                await createDecoratedPhotoCanvas();

            const downloadUrl =
                await canvasToBlobUrl(decoratedCanvas);

            downloadPhoto(
                downloadUrl,
                'aerosnap-photo.png'
            );

            // Revoke generated URL after download begins
            setTimeout(() => {
                URL.revokeObjectURL(downloadUrl);
            }, 5000);

        } catch (error) {
            console.error('Export foto gagal:', error);

            alert('Foto gagal diproses untuk download.');

        } finally {
            downloadPhotoButton.disabled = false;

            downloadPhotoButton.textContent =
                originalLabel || 'Download Photo';
        }
    });
}

// ==========================================
// PHOTO LAYOUT COMPOSITION
// ==========================================


function composeLayout(photos, layoutKey) {
    const layout = layoutConfigurations[layoutKey];

    if (!layout) {
        throw new Error('Layout tidak ditemukan.');
    }

    const photoWidth = 720;
    const photoHeight = 960;
    const gap = 12;

    const columns = layout.columns;
    const rows = layout.rows;

    const canvas = document.createElement('canvas');

    canvas.width =
        columns * photoWidth + (columns - 1) * gap;

    canvas.height =
        rows * photoHeight + (rows - 1) * gap;

    const ctx = canvas.getContext('2d');

    // Background putih
    ctx.fillStyle = '#FFFFFF';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    photos.forEach((photo, index) => {
        const column = index % columns;
        const row = Math.floor(index / columns);

        const x = column * (photoWidth + gap);
        const y = row * (photoHeight + gap);

        // Ukuran asli foto
        const sourceWidth = photo.width;
        const sourceHeight = photo.height;

        // Hitung rasio agar foto tidak gepeng
        const scale = Math.max(
            photoWidth / sourceWidth,
            photoHeight / sourceHeight
        );

        // Area sumber yang akan dipotong
        const sourceCropWidth = photoWidth / scale;
        const sourceCropHeight = photoHeight / scale;

        // Potong bagian tengah foto secara proporsional
        const sourceX = (sourceWidth - sourceCropWidth) / 2;
        const sourceY = (sourceHeight - sourceCropHeight) / 2;

        // Gambar foto tanpa mengubah rasio aslinya
        ctx.drawImage(
            photo,
            sourceX,
            sourceY,
            sourceCropWidth,
            sourceCropHeight,
            x,
            y,
            photoWidth,
            photoHeight
        );
    });

    return canvas;
}


// ==========================================
// PHOTO SESSION
// ==========================================

async function startPhotoSession() {
    if (isPhotoSessionActive || countdownRunning) return;

    if (!cameraStream) {
        alert('Buka kamera terlebih dahulu sebelum mengambil foto.');
        return;
    }

    const layout = layoutConfigurations[selectedLayout];

    if (!layout) {
        alert('Layout belum dipilih.');
        return;
    }

    isPhotoSessionActive = true;
    currentPhotoIndex = 0;
    sessionPhotos = [];

    if (takePhotoButton) {
        takePhotoButton.disabled = true;
    }

    try {
        for (let i = 0; i < layout.count; i++) {
            currentPhotoIndex = i + 1;

            console.log(
                `Mengambil foto ${currentPhotoIndex} dari ${layout.count}`
            );

            // Countdown before each photo
            await runCountdown(selectedCountdown);

            // Capture image without frame
            const canvas = captureCameraImage();

            if (!canvas) {
                throw new Error('Gagal mengambil gambar dari kamera.');
            }

            sessionPhotos.push(canvas);

            // Short pause between photos
            if (i < layout.count - 1) {
                await wait(500);
            }
        }

        // Compose all photos into selected layout
        const finalCanvas = composeLayout(
            sessionPhotos,
            selectedLayout
        );

        const finalPhotoUrl =
            await canvasToBlobUrl(finalCanvas);

        showPhotoResult(finalPhotoUrl);
        addPhotoToGallery(finalPhotoUrl);

        // Bring Result section into view
        photoResult?.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });

        console.log('Photo session selesai.');

    } catch (error) {
        console.error('Photo session gagal:', error);

        alert('Terjadi kesalahan saat mengambil foto.');

    } finally {
        isPhotoSessionActive = false;
        countdownRunning = false;

        if (takePhotoButton) {
            takePhotoButton.disabled = false;
        }
    }
}

// ==========================================
// TAKE PHOTO BUTTON
// ==========================================

if (takePhotoButton) {
    takePhotoButton.addEventListener('click', async () => {
        if (isPhotoSessionActive || countdownRunning) return;

        await startPhotoSession();
    });
}

// ==========================================
// TAKE ANOTHER PHOTO
// ==========================================

if (takeAnotherPhotoButton) {
    takeAnotherPhotoButton.addEventListener('click', () => {
        // Remove previous result URL
        if (latestPhotoUrl) {
            URL.revokeObjectURL(latestPhotoUrl);
            latestPhotoUrl = null;
        }

        if (photoResult) {
            photoResult.classList.add('hidden');
        }

        photoStickers = [];
        activeStickerId = null;
        selectedFrame = 'none';
        selectedStickerTool = 'none';

        renderStickerOverlay();

        if (cameraPreview) {
            cameraPreview.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }

        sessionPhotos = [];
        currentPhotoIndex = 0;
        isPhotoSessionActive = false;

        if (takePhotoButton) {
            takePhotoButton.disabled = !cameraStream;
        }
    });
}

// ==========================================
// INITIAL SETTINGS
// ==========================================

updateCountdownButtons();
renderGallery();

// ==========================================
// PAGE CLEANUP
// ==========================================

window.addEventListener('pagehide', () => {
    stopCamera();

    capturedPhotos.forEach((photo) => {
        URL.revokeObjectURL(photo.url);
    });

    if (latestPhotoUrl) {
        URL.revokeObjectURL(latestPhotoUrl);
    }
});
