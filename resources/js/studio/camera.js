import { t } from './ui.js';

/** Camera engine on top of MediaDevices.getUserMedia. */
const RES = {
  auto: { width: { ideal: 1920 }, height: { ideal: 1080 } },
  720: { width: { ideal: 1280 }, height: { ideal: 720 } },
  1080: { width: { ideal: 1920 }, height: { ideal: 1080 } },
  max: { width: { ideal: 3840 }, height: { ideal: 2160 } },
};

export function describeCameraError(err) {
  let code = 'unknown';
  if (!window.isSecureContext || !navigator.mediaDevices?.getUserMedia) code = 'insecure';
  else if (['NotAllowedError', 'PermissionDeniedError', 'SecurityError'].includes(err?.name)) code = 'denied';
  else if (['NotFoundError', 'DevicesNotFoundError'].includes(err?.name)) code = 'missing';
  else if (['NotReadableError', 'TrackStartError', 'AbortError'].includes(err?.name)) code = 'busy';
  else if (err?.name === 'OverconstrainedError') code = 'constraint';
  return { code, title: t(`cam_${code}_t`), message: code === 'unknown' && err?.message ? err.message : t(`cam_${code}_m`) };
}

export class Camera {
  constructor(video) { this.video = video; this.stream = null; this.facing = 'user'; this.deviceId = null; this.devices = []; }
  get active() { return !!this.stream; }

  async start({ resolution = 'auto' } = {}) {
    if (!navigator.mediaDevices?.getUserMedia) throw Object.assign(new Error('unsupported'), { name: 'SecurityError' });
    this.stop();
    const base = this.deviceId ? { deviceId: { exact: this.deviceId } } : { facingMode: { ideal: this.facing } };
    const attempt = (res) => navigator.mediaDevices.getUserMedia({ audio: false, video: { ...base, ...(res || {}) } });
    try { this.stream = await attempt(RES[resolution] || RES.auto); }
    catch (e) { if (e?.name === 'OverconstrainedError') this.stream = await attempt(null); else throw e; }
    this.video.srcObject = this.stream;
    this.video.muted = true;
    await this.video.play().catch(() => {});
    await new Promise((r) => (this.video.videoWidth ? r() : this.video.addEventListener('loadedmetadata', r, { once: true })));
    await this.refreshDevices();
    const settings = this.stream.getVideoTracks()[0]?.getSettings?.() || {};
    if (settings.deviceId) this.deviceId = settings.deviceId;
    return { width: this.video.videoWidth, height: this.video.videoHeight };
  }

  async refreshDevices() {
    try { this.devices = (await navigator.mediaDevices.enumerateDevices()).filter((d) => d.kind === 'videoinput'); } catch { this.devices = []; }
    return this.devices;
  }

  async switch(resolution) {
    if (this.devices.length > 1) {
      const i = this.devices.findIndex((d) => d.deviceId === this.deviceId);
      this.deviceId = this.devices[(i + 1) % this.devices.length].deviceId;
    } else { this.deviceId = null; this.facing = this.facing === 'user' ? 'environment' : 'user'; }
    return this.start({ resolution });
  }

  stop() {
    this.stream?.getTracks().forEach((t) => t.stop());
    this.stream = null;
    this.video.srcObject = null;
  }

  /** Grab the current frame as a canvas (mirrored to match the preview when asked). */
  capture(mirror) {
    const v = this.video, k = Math.min(1, 2200 / Math.max(v.videoWidth, v.videoHeight));
    const c = document.createElement('canvas');
    c.width = Math.round(v.videoWidth * k); c.height = Math.round(v.videoHeight * k);
    const x = c.getContext('2d');
    if (mirror) { x.translate(c.width, 0); x.scale(-1, 1); }
    x.drawImage(v, 0, 0, c.width, c.height);
    return c;
  }
}
