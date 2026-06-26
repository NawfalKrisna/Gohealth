<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!empty($_SESSION['flash'])):
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    Swal.fire({
        toast: true,
        position: 'top',
        icon: '<?= $_SESSION['flash']['type'] ?>',
        title: '<?= $_SESSION['flash']['message'] ?>',
        showConfirmButton: false,
        timer: 2500,
        timerProgressBar: true,
        background: '#ffffff',
        color: '#111827',
        customClass: {
            popup: 'swal-top-center'
        }
    });
});
</script>
<?php unset($_SESSION['flash']); endif; ?>
