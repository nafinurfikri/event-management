import { Html5Qrcode, Html5QrcodeSupportedFormats } from 'html5-qrcode';

const verifyUrl = document.getElementById('verify-url')?.dataset.url ?? '';
const csrfToken = document.querySelector('input[name="_token"]')?.value ?? '';
const hint = document.getElementById('scanner-hint');
const counter = document.getElementById('attendance-counter');
const manualPanel = document.getElementById('manual-code-panel');
const manualInput = document.getElementById('manual-code-input');
const manualChevron = document.getElementById('manual-chevron');
const manualToggle = document.getElementById('btn-toggle-manual');
const cameraButton = document.getElementById('btn-camera-switch');
const cameraLabel = document.getElementById('camera-label');
const flashButton = document.getElementById('btn-flashlight');
const flashIcon = document.getElementById('flash-icon');
const flashLabel = document.getElementById('flash-label');

const defaultHint = 'Arahkan kamera ke QR Code tiket peserta';
const sheets = {
    success: document.getElementById('sheet-success'),
    duplicate: document.getElementById('sheet-duplicate'),
    invalid: document.getElementById('sheet-invalid'),
};

const scanner = new Html5Qrcode('qr-reader', {
    formatsToSupport: [Html5QrcodeSupportedFormats.QR_CODE],
    verbose: false,
});

let facingMode = 'environment';
let flashOn = false;
let busy = false;
let manualOpen = true;
let lastScan = { code: '', at: 0 };

function setHint(message) {
    if (hint) {
        hint.textContent = message;
    }
}

function setText(id, value) {
    const element = document.getElementById(id);
    if (element) {
        element.textContent = value ?? '-';
    }
}

function hideSheets() {
    Object.values(sheets).forEach((sheet) => {
        sheet?.classList.add('hidden');
        sheet?.classList.remove('flex');
    });
}

function notify(status) {
    if (navigator.vibrate) {
        navigator.vibrate(status === 'success' ? [80, 50, 80] : 150);
    }

    try {
        const AudioContextClass = window.AudioContext ?? window.webkitAudioContext;
        if (! AudioContextClass) {
            return;
        }
        const context = new AudioContextClass();
        const oscillator = context.createOscillator();
        const gain = context.createGain();
        oscillator.type = 'sine';
        oscillator.frequency.value = status === 'success' ? 880 : status === 'duplicate' ? 520 : 220;
        gain.gain.value = 0.08;
        oscillator.connect(gain);
        gain.connect(context.destination);
        oscillator.start();
        oscillator.stop(context.currentTime + 0.18);
    } catch (error) {
        return;
    }
}

function showSheet(status) {
    hideSheets();
    const sheet = sheets[status];
    sheet?.classList.remove('hidden');
    sheet?.classList.add('flex');

    if (scanner.isScanning) {
        scanner.pause();
    }

    notify(status);
}

async function resumeScanner() {
    hideSheets();
    setHint(defaultHint);

    try {
        if (scanner.isScanning) {
            scanner.resume();
        } else {
            await startScanner();
        }
    } catch (error) {
        setHint('Kamera tidak dapat dibuka — gunakan input kode manual.');
    }
}

function applyResult(data, fallbackCode) {
    if (counter && data.attendance?.label) {
        counter.textContent = data.attendance.label;
    }

    if (data.status === 'success') {
        setText('success-name', data.name);
        setText('success-code', data.ticket_code ?? fallbackCode);
        setText('success-time', data.checked_in_at ? `${data.checked_in_at} WIB` : '-');
        showSheet('success');
        return;
    }

    if (data.status === 'duplicate') {
        setText('duplicate-name', data.name);
        const time = data.previous_check_in_at ? `pukul ${data.previous_check_in_at}` : 'sebelumnya';
        const gate = data.previous_scanner_label ? ` di ${data.previous_scanner_label}` : '';
        setText('duplicate-note', `Sudah check-in ${time}${gate}.`);
        showSheet('duplicate');
        return;
    }

    setText('invalid-code', data.raw_code || fallbackCode || '-');
    setText('invalid-note', data.message || 'Kode QR tidak ditemukan atau pembayaran belum di-approve.');
    showSheet('invalid');
}

async function verifyTicket(code) {
    if (busy || ! code) {
        return;
    }

    busy = true;
    setHint('Memverifikasi tiket...');

    try {
        const response = await fetch(verifyUrl, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ code }),
        });
        const data = await response.json();

        applyResult(data, code);
    } catch (error) {
        applyResult({
            status: 'invalid',
            message: 'Gagal menghubungi server. Coba lagi.',
            raw_code: code,
        }, code);
    } finally {
        busy = false;
    }
}

function onScanSuccess(decodedText) {
    const now = Date.now();
    if (decodedText === lastScan.code && now - lastScan.at < 3000) {
        return;
    }

    lastScan = { code: decodedText, at: now };
    void verifyTicket(decodedText);
}

async function startScanner() {
    try {
        await scanner.start(
            { facingMode },
            {
                fps: 10,
                qrbox: (width, height) => {
                    const size = Math.floor(Math.min(width, height) * 0.65);
                    return { width: size, height: size };
                },
            },
            onScanSuccess,
            () => {},
        );
        setHint(defaultHint);
    } catch (error) {
        setHint('Kamera tidak tersedia — gunakan input kode manual.');
    }
}

cameraButton?.addEventListener('click', async () => {
    facingMode = facingMode === 'environment' ? 'user' : 'environment';
    cameraLabel.textContent = facingMode === 'environment' ? 'Ganti Kamera' : 'Kamera Depan';
    setHint(facingMode === 'environment' ? defaultHint : 'Kamera depan aktif — arahkan QR Code');

    try {
        if (scanner.isScanning) {
            await scanner.stop();
        }
        await startScanner();
    } catch (error) {
        setHint('Kamera tidak dapat diganti — gunakan input kode manual.');
    }
});

flashButton?.addEventListener('click', async () => {
    let capabilities = {};
    try {
        capabilities = scanner.getRunningTrackCapabilities?.() ?? {};
    } catch (error) {
        capabilities = {};
    }

    if (! ('torch' in capabilities)) {
        flashLabel.textContent = 'Lampu Tidak Didukung';
        flashButton.disabled = true;
        return;
    }

    try {
        flashOn = ! flashOn;
        await scanner.applyVideoConstraints({ advanced: [{ torch: flashOn }] });
        flashButton.setAttribute('aria-pressed', flashOn ? 'true' : 'false');
        flashIcon.textContent = flashOn ? 'flash_on' : 'flash_off';
        flashIcon.classList.toggle('text-warning', flashOn);
        flashIcon.classList.toggle('text-on-surface-subtle', ! flashOn);
        flashLabel.textContent = flashOn ? 'Lampu Nyala' : 'Lampu Mati';
    } catch (error) {
        flashOn = ! flashOn;
        flashLabel.textContent = 'Lampu Tidak Didukung';
        flashButton.disabled = true;
    }
});

manualToggle?.addEventListener('click', () => {
    manualOpen = ! manualOpen;
    manualToggle.setAttribute('aria-expanded', manualOpen ? 'true' : 'false');
    manualPanel?.classList.toggle('hidden', ! manualOpen);
    manualChevron.textContent = manualOpen ? 'expand_less' : 'expand_more';
});

manualPanel?.addEventListener('submit', (event) => {
    event.preventDefault();
    const code = manualInput?.value.trim().toUpperCase() ?? '';

    if (! code) {
        applyResult({
            status: 'invalid',
            message: 'Masukkan kode tiket terlebih dahulu.',
            raw_code: '-',
        }, '');
        return;
    }

    manualInput.value = '';
    void verifyTicket(code);
});

document.getElementById('btn-success-next')?.addEventListener('click', () => void resumeScanner());
document.getElementById('btn-duplicate-close')?.addEventListener('click', () => void resumeScanner());
document.getElementById('btn-invalid-retry')?.addEventListener('click', () => void resumeScanner());

void startScanner();
