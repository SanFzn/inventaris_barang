document.addEventListener('DOMContentLoaded', () => {
    let returnFormId = null;

    document.querySelectorAll('.btn-confirm-return').forEach((button) => {
        button.addEventListener('click', function () {
            returnFormId = this.getAttribute('data-form-id');
            document.getElementById('confirmReturnItemName').textContent = this.getAttribute('data-barang-name');
            new bootstrap.Modal(document.getElementById('confirmReturnModal')).show();
        });
    });

    document.getElementById('confirmReturnBtn').addEventListener('click', () => {
        if (returnFormId) document.getElementById(returnFormId).submit();
    });
});
