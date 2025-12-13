</div> 


<script src="/assets/js/app.js"></script>

<script>
    <?php if (isset($_SESSION['flash'])): ?>
        Swal.fire({
            icon: '<?= $_SESSION['flash']['type'] ?>',
            title: '<?= $_SESSION['flash']['type'] == "success" ? "Success!" : "Error!" ?>',
            text: '<?= $_SESSION['flash']['message'] ?>',
            timer: 3000,
            showConfirmButton: false
        });
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
</script>
</body>
</html>