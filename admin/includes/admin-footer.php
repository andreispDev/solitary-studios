        </div><!-- /.admin-content -->
    </div><!-- /.admin-main -->

</div><!-- /.admin-layout -->

<!-- The CSRF token, so admin.js can send it with every AJAX request -->
<script>
    var CSRF_TOKEN = '<?= csrf_token() ?>';
</script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="assets/js/admin.js"></script>

</body>
</html>
