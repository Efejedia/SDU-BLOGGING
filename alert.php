<?php if (isset($_SESSION['msg'])): ?>
    <script>
        window.appNotification = {
            message: "<?php echo $_SESSION['msg']; ?>",
            type: "<?php echo $_SESSION['status']; ?>"
        };
    </script>
    <?php 
        unset($_SESSION['msg']);
        unset($_SESSION['status']);
    ?>
<?php endif; ?>