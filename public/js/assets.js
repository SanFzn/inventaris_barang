/**
 * Asset Management Page Script (/aset)
 */
document.addEventListener("DOMContentLoaded", () => {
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

    const assetNameInput = document.getElementById("nama_barang");
    const assetCodeInput = document.getElementById("kode_barang");

    if (assetNameInput && assetCodeInput) {
        const updateAssetCode = () => {
            const prefix = assetNameInput.value
                .trim()
                .slice(0, 4)
                .toUpperCase();
            assetCodeInput.value = prefix
                ? `BRG-${prefix}-${Math.floor(Math.random() * 900) + 100}`
                : "";
        };

        assetNameInput.addEventListener("input", updateAssetCode);
        updateAssetCode();
    }

    document.querySelectorAll('.asset-card-img[data-fallback-src]').forEach((image) => {
        image.addEventListener('error', () => {
            image.src = image.dataset.fallbackSrc;
        }, { once: true });
    });

    if (document.body.hasAttribute('data-user-role') && !['admin', 'super_admin'].includes(document.body.dataset.userRole)) {
        const borrowModal = document.getElementById('borrowAssetModal');
        const detailModal = document.getElementById('detailAssetModal');

        if (borrowModal) {
            borrowModal.addEventListener('show.bs.modal', (event) => {
                const button = event.relatedTarget;
                document.getElementById('borrowAssetId').value = button.getAttribute('data-barang-id');
                document.getElementById('borrowAssetName').value =
                    button.getAttribute('data-barang-kode') + ' - ' + button.getAttribute('data-barang-name');
            });
        }

        if (detailModal) {
            detailModal.addEventListener('show.bs.modal', (event) => {
                const button = event.relatedTarget;
                const status = button.getAttribute('data-barang-status');
                const statusBadge = document.getElementById('detailAssetStatus');

                statusBadge.textContent = status === 'tersedia' ? 'Tersedia' : status === 'dipinjam' ? 'Dipinjam' : 'Tidak Tersedia';
                statusBadge.className = status === 'tersedia'
                    ? 'badge bg-success px-2 py-1'
                    : status === 'dipinjam'
                        ? 'badge bg-warning text-dark px-2 py-1'
                        : 'badge bg-secondary px-2 py-1';

                document.getElementById('detailAssetName').textContent = button.getAttribute('data-barang-name');
                document.getElementById('detailAssetCode').textContent = button.getAttribute('data-barang-kode');
                document.getElementById('detailAssetCategory').textContent = button.getAttribute('data-barang-kategori');
                document.getElementById('detailAssetLocation').textContent = button.getAttribute('data-barang-lokasi');
                document.getElementById('detailAssetTanggal').textContent = button.getAttribute('data-barang-tgl');
                document.getElementById('detailAssetPrice').textContent = button.getAttribute('data-barang-harga');
                document.getElementById('detailAssetSpec').textContent = button.getAttribute('data-barang-spec') || 'Tidak ada spesifikasi.';
                document.getElementById('detailAssetImage').src = button.getAttribute('data-barang-image');
            });
        }
    }

    const deleteModalElement = document.getElementById("deleteConfirmModal");
    const confirmDeleteButton = document.getElementById("confirmDeleteButton");
    const deleteAssetName = document.getElementById("deleteAssetName");

    if (!deleteModalElement || !confirmDeleteButton || !deleteAssetName) {
        return;
    }

    const deleteModal = new bootstrap.Modal(deleteModalElement);
    let pendingDeleteForm = null;

    document.querySelectorAll(".delete-asset-form").forEach((form) => {
        form.addEventListener("submit", (event) => {
            event.preventDefault();
            pendingDeleteForm = form;
            deleteAssetName.textContent = form.dataset.assetName || "";
            deleteModal.show();
        });
    });

    confirmDeleteButton.addEventListener("click", () => {
        if (pendingDeleteForm) {
            pendingDeleteForm.submit();
        }
    });

    // Word Counter & Validation for Spesifikasi / Deskripsi
    function countWords(text) {
        const trimmed = (text || "").trim();
        if (!trimmed) return 0;
        const matches = trimmed.match(/\S+/g);
        return matches ? matches.length : 0;
    }

    function initWordCounter(textarea) {
        const wrapper = textarea.closest("div") || textarea.parentElement;
        const counter = wrapper ? wrapper.querySelector(".word-counter") : null;
        const minWords = 5;

        function update() {
            const words = countWords(textarea.value);
            if (!counter) return;

            if (words < minWords) {
                counter.textContent = `${words} / ${minWords} kata (kurang ${minWords - words} kata)`;
                counter.className = "word-counter text-danger small fw-semibold";
                const fieldName = textarea.name === 'keterangan' ? 'Keterangan peminjaman' : 'Deskripsi / spesifikasi';
                textarea.setCustomValidity(`${fieldName} wajib diisi minimal ${minWords} kata (saat ini ${words} kata).`);
            } else {
                counter.textContent = `${words} / ${minWords} kata ✓`;
                counter.className = "word-counter text-success small fw-semibold";
                textarea.setCustomValidity("");
            }
        }

        textarea.addEventListener("input", update);
        update();
    }

    document.querySelectorAll(".asset-desc-input, textarea[name='spesifikasi'], .loan-note-input").forEach(initWordCounter);
});
