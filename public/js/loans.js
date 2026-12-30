document.addEventListener('DOMContentLoaded', () => {
    const note = document.querySelector('.loan-note-input');
    const counter = note?.parentElement.querySelector('.word-counter');
    if (note && counter) {
        const updateWordCount = () => {
            const words = note.value.trim().match(/\S+/g)?.length || 0;
            counter.textContent = `${words} / 5 kata${words < 5 ? ` (kurang ${5 - words} kata)` : ''}`;
            counter.className = `word-counter small fw-semibold ${words < 5 ? 'text-danger' : 'text-success'}`;
            note.setCustomValidity(words < 5 ? `Keterangan peminjaman wajib diisi minimal 5 kata (saat ini ${words} kata).` : '');
        };

        note.addEventListener('input', updateWordCount);
        updateWordCount();
    }

    const returnForm = document.getElementById('confirmReturnForm');

    document.querySelectorAll('.btn-confirm-return').forEach((button) => {
        button.addEventListener('click', function () {
            returnForm.action = this.getAttribute('data-return-url');
            document.getElementById('confirmReturnItemName').textContent = this.getAttribute('data-barang-name');
            new bootstrap.Modal(document.getElementById('confirmReturnModal')).show();
        });
    });
});
