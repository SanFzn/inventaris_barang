/**
 * Standalone QR Scanner Page Script (/qr/pindai)
 */
document.addEventListener('DOMContentLoaded', () => {
    const readerContainer = document.getElementById('qr-reader');
    if (!readerContainer) return;

    const lookupUrl = document.body.dataset.lookupUrl;
    const reader = typeof Html5Qrcode === 'undefined' ? null : new Html5Qrcode('qr-reader');
    const status = document.getElementById('scan-status');
    const cameraButton = document.getElementById('start-camera');
    const photoButton = document.getElementById('scan-photo');
    const photoInput = document.getElementById('photo-input');
    const resultModalElement = document.getElementById('scanResultModal');
    const resultModal = resultModalElement ? new bootstrap.Modal(resultModalElement) : null;
    let cameraRunning = false;
    let scanHandled = false;

    function showStatus(message, type = 'secondary') {
        status.className = `alert alert-${type}`;
        status.textContent = message;
    }

    function getCameraErrorMessage(error) {
        if (window.isSecureContext === false) {
            return 'Kamera membutuhkan koneksi aman. Buka aplikasi melalui HTTPS atau localhost.';
        }

        switch (error?.name) {
            case 'NotAllowedError':
            case 'PermissionDeniedError':
                return 'Izin kamera ditolak. Izinkan akses kamera di pengaturan browser, lalu coba lagi.';
            case 'NotFoundError':
            case 'DevicesNotFoundError':
                return 'Kamera tidak ditemukan. Periksa apakah perangkat memiliki kamera yang berfungsi.';
            case 'NotReadableError':
            case 'TrackStartError':
                return 'Kamera sedang digunakan aplikasi lain. Tutup aplikasi tersebut, lalu coba lagi.';
            case 'OverconstrainedError':
            case 'ConstraintNotSatisfiedError':
                return 'Kamera tidak mendukung mode yang diminta. Coba pilih Foto atau kamera lain.';
            default: {
                const detail = error?.message || String(error);
                return `Kamera gagal dibuka: ${detail}. Periksa izin browser dan gunakan HTTPS atau localhost.`;
            }
        }
    }

    function showAssetDetails(barang) {
        const statusLabels = {
            tersedia: 'Tersedia',
            dipinjam: 'Dipinjam',
            rusak: 'Rusak',
            maintenance: 'Maintenance',
        };
        const statusClasses = {
            tersedia: 'bg-success',
            dipinjam: 'bg-warning text-dark',
            rusak: 'bg-danger',
            maintenance: 'bg-secondary',
        };
        const assetStatus = barang.status || '';
        const statusBadge = document.getElementById('scanAssetStatus');

        statusBadge.textContent = statusLabels[assetStatus] || assetStatus || 'Status tidak diketahui';
        statusBadge.className = `badge px-2 py-1 ${statusClasses[assetStatus] || 'bg-secondary'}`;
        document.getElementById('scanAssetImage').src = barang.gambar;
        document.getElementById('scanAssetImage').alt = `Foto ${barang.nama_barang}`;
        document.getElementById('scanAssetName').textContent = barang.nama_barang;
        document.getElementById('scanAssetCode').textContent = barang.kode_barang;
        document.getElementById('scanAssetCategory').textContent = barang.kategori;
        document.getElementById('scanAssetLocation').textContent = barang.lokasi;
        document.getElementById('scanAssetDate').textContent = barang.tanggal_pembelian;
        document.getElementById('scanAssetPrice').textContent = barang.harga;
        document.getElementById('scanAssetSpecification').textContent = barang.spesifikasi;
        resultModal.show();
    }

    async function lookupAsset(decodedText) {
        const code = decodedText.trim();
        if (!code) {
            showStatus('QR tidak berisi kode barang yang valid.', 'warning');
            return;
        }

        showStatus('QR terbaca. Mencari data barang...', 'info');
        try {
            const response = await fetch(`${lookupUrl}?code=${encodeURIComponent(code)}`, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
            });
            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Data barang tidak dapat ditemukan.');
            }

            showAssetDetails(data);
            showStatus('Detail barang berhasil dimuat.', 'success');
        } catch (error) {
            const message = error instanceof TypeError
                ? 'Tidak dapat terhubung ke server. Periksa koneksi internet, lalu coba lagi.'
                : error.message || 'Detail barang gagal dimuat.';
            showStatus(message, 'danger');
        }
    }

    if (!reader) {
        showStatus('Pemindai QR tidak termuat. Periksa koneksi internet, lalu muat ulang halaman.', 'danger');
        cameraButton.disabled = true;
        photoButton.disabled = true;
        return;
    }

    async function stopCamera() {
        if (!cameraRunning) return;

        await reader.stop();
        cameraRunning = false;
        cameraButton.innerHTML = '<i class="bi bi-camera me-1"></i>Buka Kamera';
        reader.clear();
    }

    async function handleScan(decodedText) {
        if (scanHandled) return;
        scanHandled = true;

        if (cameraRunning) {
            try {
                await stopCamera();
            } catch (error) {
                showStatus(`QR terbaca, tetapi kamera gagal dihentikan: ${error.message || error}`, 'warning');
            }
        }

        await lookupAsset(decodedText);
    }

    cameraButton.addEventListener('click', async () => {
        if (cameraRunning) {
            try {
                await stopCamera();
                showStatus('Kamera ditutup.');
            } catch (error) {
                showStatus(`Kamera gagal dihentikan: ${error.message || error}`, 'danger');
            }
            return;
        }

        if (window.isSecureContext === false || !navigator.mediaDevices?.getUserMedia) {
            showStatus('Kamera membutuhkan HTTPS atau localhost. Buka aplikasi melalui koneksi aman.', 'danger');
            return;
        }

        scanHandled = false;
        showStatus('Meminta izin kamera...', 'info');
        try {
            const cameras = await Html5Qrcode.getCameras();
            if (!cameras.length) {
                const error = new Error('Tidak ada kamera yang tersedia.');
                error.name = 'NotFoundError';
                throw error;
            }

            const backCamera = cameras.find((camera) => /back|rear|environment|belakang/i.test(camera.label || ''));
            const cameraWithLabel = cameras.find((camera) => camera.label);
            const cameraInput = backCamera
                ? backCamera.id
                : cameraWithLabel
                    ? cameraWithLabel.id
                    : { facingMode: 'environment' };

            await reader.start(
                cameraInput,
                { fps: 10, qrbox: { width: 250, height: 250 }, disableFlip: false },
                handleScan,
                () => {}
            );
            cameraRunning = true;
            cameraButton.innerHTML = '<i class="bi bi-camera-fill me-1"></i>Kamera Aktif';
            showStatus('Arahkan kamera ke kode QR.', 'info');
        } catch (error) {
            showStatus(getCameraErrorMessage(error), 'danger');
        }
    });

    photoButton.addEventListener('click', () => photoInput.click());
    photoInput.addEventListener('change', async (event) => {
        const file = event.target.files[0];
        if (!file) return;

        scanHandled = false;
        showStatus('Membaca QR dari foto...', 'info');
        try {
            if (cameraRunning) {
                await stopCamera();
            }
            const decodedText = await reader.scanFile(file, false);
            await handleScan(decodedText);
        } catch (error) {
            showStatus(error.message || 'Kode QR tidak ditemukan pada foto.', 'warning');
        } finally {
            photoInput.value = '';
        }
    });
});
