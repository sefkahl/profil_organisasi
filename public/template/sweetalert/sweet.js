
// Alert biasa
function showAlert(title, icon = 'success') {
    Swal.fire({
        title: title,
        icon: icon,
        draggable: true
    });
}

// Konfigurasi Toast
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.onmouseenter = Swal.stopTimer;
        toast.onmouseleave = Swal.resumeTimer;
    }
});

// Fungsi menampilkan Toast
function showToast(title, icon = 'success') {
    Toast.fire({
        icon: icon,
        title: title
    });
}

// Konfirmasi hapus data
document.addEventListener('click', function(e) {

    const tombol = e.target.closest('.btn-hapus');

    if (tombol) {
        e.preventDefault();

        Swal.fire({
            title: 'Yakin Hapus  Data?',
            text: tombol.dataset.jenis + ' : ' + tombol.dataset.nama,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#7d6c70'

        }).then((result) => {

            if (result.isConfirmed) {
                tombol.closest('form').submit();
            }

        });
    }

});
