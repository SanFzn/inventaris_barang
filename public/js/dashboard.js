/**
 * Dashboard QR Scanner Modal Script
 */
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.harga-input').forEach((input) => {
        const rawInput = input.parentElement?.querySelector('.harga-raw-input');

        const formatRupiah = (value) => {
            const digits = value.replace(/\D/g, '');
            if (!digits) {
                if (rawInput) rawInput.value = '';
                return '';
            }

            const formatted = new Intl.NumberFormat('id-ID').format(Number(digits));
            if (rawInput) rawInput.value = digits;
            return `${formatted}`;
        };

        const initialValue = rawInput ? rawInput.value : input.value;
        if (initialValue) {
            input.value = formatRupiah(String(initialValue));
        }

        input.addEventListener('input', () => {
            input.value = formatRupiah(input.value);
        });
    });

    const modalElement = document.getElementById('scanQrModal');
    if (modalElement) {
        const lookupUrl = modalElement.dataset.lookupUrl;
        const dashboardStatus = document.getElementById('dashboard-scan-status');
        const dashboardResult = document.getElementById('dashboard-scan-result');
        const dashboardCameraButton = document.getElementById('dashboard-camera-button');
        const dashboardPhotoButton = document.getElementById('dashboard-photo-button');
        const dashboardPhotoInput = document.getElementById('dashboard-photo-input');
        let dashboardReader = null;
        let dashboardCameraRunning = false;
        let dashboardReaderRendered = false;
        let dashboardScanHandled = false;

        function setDashboardStatus(message, type = 'secondary') {
            dashboardStatus.className = `alert alert-${type} mt-3`;
            dashboardStatus.textContent = message;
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

        function setDashboardAssetDetails(barang) {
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
            const status = barang.status || '';
            const statusBadge = document.getElementById('dashboard-scan-asset-status');

            statusBadge.textContent = statusLabels[status] || status || 'Status tidak diketahui';
            statusBadge.className = `badge mb-2 ${statusClasses[status] || 'bg-secondary'}`;
            document.getElementById('dashboard-scan-image').src = barang.gambar;
            document.getElementById('dashboard-scan-image').alt = `Foto ${barang.nama_barang}`;
            document.getElementById('dashboard-scan-name').textContent = barang.nama_barang;
            document.getElementById('dashboard-scan-code').textContent = barang.kode_barang;
            document.getElementById('dashboard-scan-category').textContent = barang.kategori;
            document.getElementById('dashboard-scan-location').textContent = barang.lokasi;
            document.getElementById('dashboard-scan-date').textContent = barang.tanggal_pembelian;
            document.getElementById('dashboard-scan-price').textContent = barang.harga;
            document.getElementById('dashboard-scan-specification').textContent = barang.spesifikasi;
            dashboardResult.classList.remove('d-none');
        }

        async function showDashboardAsset(decodedText) {
            const code = decodedText.trim();
            dashboardResult.classList.add('d-none');
            if (!code) {
                setDashboardStatus('QR tidak berisi kode barang yang valid.', 'warning');
                return;
            }
            setDashboardStatus('QR terbaca. Mencari data barang...', 'info');

            try {
                const response = await fetch(`${lookupUrl}?code=${encodeURIComponent(code)}`, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });
                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Data barang tidak dapat ditemukan.');
                }

                setDashboardAssetDetails(data);
                setDashboardStatus('Detail barang berhasil dimuat.', 'success');
            } catch (error) {
                const message = error instanceof TypeError
                    ? 'Tidak dapat terhubung ke server. Periksa koneksi internet, lalu coba lagi.'
                    : error.message || 'Detail barang gagal dimuat.';
                setDashboardStatus(message, 'danger');
            }
        }

        if (typeof Html5Qrcode === 'undefined') {
            setDashboardStatus('Pemindai QR tidak termuat. Periksa koneksi internet, lalu muat ulang halaman.', 'danger');
            dashboardCameraButton.disabled = true;
            dashboardPhotoButton.disabled = true;
        } else {
            dashboardReader = new Html5Qrcode('dashboard-qr-reader');

            async function stopDashboardCamera() {
                if (!dashboardCameraRunning) return;

                await dashboardReader.stop();
                dashboardCameraRunning = false;
                dashboardCameraButton.innerHTML = '<i class="bi bi-camera me-1"></i>Buka Kamera';
                dashboardReader.clear();
                dashboardReaderRendered = false;
            }

            async function handleDashboardScan(decodedText) {
                if (dashboardScanHandled) return;
                dashboardScanHandled = true;

                if (dashboardCameraRunning) {
                    try {
                        await stopDashboardCamera();
                    } catch (error) {
                        setDashboardStatus(`QR terbaca, tetapi kamera gagal dihentikan: ${error.message || error}`, 'warning');
                    }
                }

                await showDashboardAsset(decodedText);
            }

            dashboardCameraButton.addEventListener('click', async () => {
                if (dashboardCameraRunning) {
                    try {
                        await stopDashboardCamera();
                        setDashboardStatus('Kamera ditutup.', 'secondary');
                    } catch (error) {
                        setDashboardStatus(`Kamera gagal dihentikan: ${error.message || error}`, 'danger');
                    }
                    return;
                }

                if (window.isSecureContext === false || !navigator.mediaDevices?.getUserMedia) {
                    setDashboardStatus('Kamera membutuhkan HTTPS atau localhost. Buka aplikasi melalui koneksi aman.', 'danger');
                    return;
                }

                dashboardResult.classList.add('d-none');
                setDashboardStatus('Meminta izin kamera...', 'info');
                dashboardScanHandled = false;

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

                    await dashboardReader.start(
                        cameraInput,
                        { fps: 10, qrbox: { width: 220, height: 220 } },
                        handleDashboardScan,
                        () => {}
                    );
                    dashboardCameraRunning = true;
                    dashboardReaderRendered = true;
                    dashboardCameraButton.innerHTML = '<i class="bi bi-camera-fill me-1"></i>Kamera Aktif';
                    setDashboardStatus('Arahkan kamera ke kode QR.', 'info');
                } catch (error) {
                    setDashboardStatus(getCameraErrorMessage(error), 'danger');
                }
            });

            dashboardPhotoButton.addEventListener('click', () => dashboardPhotoInput.click());
            dashboardPhotoInput.addEventListener('change', async (event) => {
                const file = event.target.files[0];
                if (!file) return;

                dashboardResult.classList.add('d-none');
                dashboardScanHandled = false;
                setDashboardStatus('Membaca QR dari foto...', 'info');
                try {
                    if (dashboardCameraRunning) {
                        await stopDashboardCamera();
                    } else if (dashboardReaderRendered) {
                        dashboardReader.clear();
                        dashboardReaderRendered = false;
                    }
                    const decodedText = await dashboardReader.scanFile(file, false);
                    await handleDashboardScan(decodedText);
                } catch (error) {
                    setDashboardStatus(error.message || 'Kode QR tidak ditemukan pada foto.', 'warning');
                }
                dashboardPhotoInput.value = '';
            });

            modalElement.addEventListener('hidden.bs.modal', async () => {
                let cameraStopError = null;
                try {
                    await stopDashboardCamera();
                } catch (error) {
                    cameraStopError = error;
                }

                dashboardResult.classList.add('d-none');
                if (cameraStopError) {
                    setDashboardStatus(`Kamera gagal dihentikan: ${cameraStopError.message || cameraStopError}`, 'danger');
                } else {
                    dashboardStatus.className = 'alert alert-secondary d-none mt-3';
                }
            });
        }
    }

    const loginAlert = document.getElementById('loginAlert');
    if (loginAlert) {
        setTimeout(() => {
            loginAlert.classList.remove('show');
            setTimeout(() => {
                if (loginAlert.parentNode) {
                    loginAlert.parentNode.removeChild(loginAlert);
                }
            }, 300);
        }, 3500);
    }

    // Word Counter & Validation for Spesifikasi / Deskripsi
    function countWords(text) {
        const trimmed = (text || '').trim();
        if (!trimmed) return 0;
        const matches = trimmed.match(/\S+/g);
        return matches ? matches.length : 0;
    }

    function initWordCounter(textarea) {
        const wrapper = textarea.closest('div') || textarea.parentElement;
        const counter = wrapper ? wrapper.querySelector('.word-counter') : null;
        const minWords = 5;

        function update() {
            const words = countWords(textarea.value);
            if (!counter) return;

            if (words < minWords) {
                counter.textContent = `${words} / ${minWords} kata (kurang ${minWords - words} kata)`;
                counter.className = 'word-counter text-danger small fw-semibold';
                textarea.setCustomValidity(`Deskripsi / spesifikasi wajib diisi minimal ${minWords} kata (saat ini ${words} kata).`);
            } else {
                counter.textContent = `${words} / ${minWords} kata ✓`;
                counter.className = 'word-counter text-success small fw-semibold';
                textarea.setCustomValidity('');
            }
        }

        textarea.addEventListener('input', update);
        update();
    }

    document.querySelectorAll('.asset-desc-input, textarea[name="spesifikasi"]').forEach(initWordCounter);

    if (document.body.dataset.page === 'dashboard') {
        let returnFormId = null;
        document.querySelectorAll('.btn-confirm-return').forEach((button) => {
            button.addEventListener('click', function () {
                returnFormId = this.getAttribute('data-form-id');
                document.getElementById('confirmReturnItemName').textContent = this.getAttribute('data-barang-name');
                new bootstrap.Modal(document.getElementById('confirmReturnModal')).show();
            });
        });

        const confirmReturnButton = document.getElementById('confirmReturnBtn');
        if (confirmReturnButton) {
            confirmReturnButton.addEventListener('click', () => {
                if (returnFormId) document.getElementById(returnFormId).submit();
            });
        }

        let currentDetailBarangId = null;
        const detailModalElement = document.getElementById('detailAssetModal');
        const detailModal = detailModalElement ? bootstrap.Modal.getOrCreateInstance(detailModalElement) : null;

        if (detailModalElement) {
            detailModalElement.addEventListener('show.bs.modal', (event) => {
                const button = event.relatedTarget;
                if (!button?.classList.contains('btn-detail-asset')) return;

                const status = button.getAttribute('data-barang-status');
                const statusBadge = document.getElementById('detailAssetStatus');
                currentDetailBarangId = button.getAttribute('data-barang-id');

                if (statusBadge) {
                    statusBadge.textContent = status === 'tersedia'
                        ? 'Tersedia'
                        : status === 'dipinjam'
                            ? 'Dipinjam'
                            : (status ? status.charAt(0).toUpperCase() + status.slice(1) : 'Tidak Tersedia');
                    statusBadge.className = status === 'tersedia'
                        ? 'badge bg-success px-2 py-1'
                        : status === 'dipinjam'
                            ? 'badge bg-warning text-dark px-2 py-1'
                            : 'badge bg-secondary px-2 py-1';
                }
                document.getElementById('detailAssetName').textContent = button.getAttribute('data-barang-name');
                document.getElementById('detailAssetCode').textContent = button.getAttribute('data-barang-kode');
                document.getElementById('detailAssetCategory').textContent = button.getAttribute('data-barang-kategori');
                document.getElementById('detailAssetLocation').textContent = button.getAttribute('data-barang-lokasi');
                document.getElementById('detailAssetTanggal').textContent = button.getAttribute('data-barang-tgl');
                document.getElementById('detailAssetPrice').textContent = button.getAttribute('data-barang-harga');
                document.getElementById('detailAssetSpec').textContent = button.getAttribute('data-barang-spec') || 'Tidak ada spesifikasi khusus.';
                document.getElementById('detailAssetImage').src = button.getAttribute('data-barang-image');

                const borrowButton = document.getElementById('detailModalBorrowBtn');
                if (borrowButton) borrowButton.classList.toggle('d-none', status !== 'tersedia');
            });
        }

        const detailModalBorrowButton = document.getElementById('detailModalBorrowBtn');
        if (detailModalBorrowButton) {
            detailModalBorrowButton.addEventListener('click', () => {
                detailModal?.hide();
                const select = document.getElementById('borrowAsset');
                if (select && currentDetailBarangId) select.value = currentDetailBarangId;
                bootstrap.Modal.getOrCreateInstance(document.getElementById('borrowAssetModal')).show();
            });
        }

        document.querySelectorAll('.btn-borrow-asset').forEach((button) => {
            button.addEventListener('click', function () {
                const select = document.getElementById('borrowAsset');
                if (select) select.value = this.getAttribute('data-barang-id');
                bootstrap.Modal.getOrCreateInstance(document.getElementById('borrowAssetModal')).show();
            });
        });
    }
});

