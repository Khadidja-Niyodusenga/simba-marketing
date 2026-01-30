</div> <!-- End container -->

<footer class="bg-dark text-light mt-5">
    <div class="container text-center py-3">
        <p class="mb-0">
            &copy; <?php echo date('Y'); ?> SIMBA Supermarket. All Rights Reserved.
        </p>
    </div>
</footer>

<?php $footer_base = (strpos($_SERVER['PHP_SELF'] ?? '', '/admin/') !== false) ? '../' : ''; ?>
<script src="<?php echo $footer_base; ?>assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
