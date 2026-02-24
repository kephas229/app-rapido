
<!-- ========== FOOTER ========== -->
<footer class="text-center py-4 mt-5 border-top">
    <div class="container">
        <p class="mb-0">
            <?php echo icon("taxi-front"); ?>
            <strong>RAPIDO</strong> &mdash; Gestion des courses de taxis interurbains &copy; <?php echo date('Y'); ?>
        </p>
    </div>
</footer>

<!-- Bootstrap 5 JS (local) -->
<script src="js/bootstrap.bundle.min.js"></script>

<!-- Script commun : auto-fermeture des alertes -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Fermeture automatique des alertes après 4 secondes
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function (alert) {
            setTimeout(function () {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 4000);
        });
    });
</script>
</body>
</html>
