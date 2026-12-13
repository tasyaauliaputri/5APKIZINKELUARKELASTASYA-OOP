
<?php
// Komponen JavaScript umum IzinLink.
?>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Konfirmasi sebelum menghapus data.
        document.querySelectorAll('[data-konfirmasi]').forEach(function (tombol) {
            tombol.addEventListener('click', function (event) {
                const pesan = tombol.getAttribute('data-konfirmasi')
                    || 'Apakah Anda yakin ingin melanjutkan?';

                if (!confirm(pesan)) {
                    event.preventDefault();
                }
            });
        });

        // Menampilkan atau menyembunyikan password.
        document.querySelectorAll('[data-toggle-password]').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                const targetId = tombol.getAttribute('data-toggle-password');
                const input = document.getElementById(targetId);

                if (!input) {
                    return;
                }

                if (input.type === 'password') {
                    input.type = 'text';
                    tombol.innerHTML = '<i class="bi bi-eye-slash"></i>';
                } else {
                    input.type = 'password';
                    tombol.innerHTML = '<i class="bi bi-eye"></i>';
                }
            });
        });

        // Menutup pesan otomatis ketika tombol tutup ditekan.
        document.querySelectorAll('[data-tutup-pesan]').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                const pesan = tombol.closest('.alert');

                if (pesan) {
                    pesan.remove();
                }
            });
        });

    });
</script>

</body>
</html>
