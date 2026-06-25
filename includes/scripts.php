<?php
// Shared scripts, back-to-top button, and toast notification
$scriptVersion = @filemtime(__DIR__ . '/../js/main.js');
if ($scriptVersion === false) {
    $scriptVersion = '1';
}
?>
    <!-- Back to Top -->
    <button class="back-to-top" id="back-to-top" aria-label="Back to top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Toast Notification -->
    <div class="toast" id="toast" role="status" aria-live="polite" aria-atomic="true">
        <div class="toast-icon"><i class="fas fa-check-circle"></i></div>
        <div class="toast-message">Message sent successfully!</div>
    </div>

    <script src="js/main.js?v=<?php echo urlencode((string) $scriptVersion); ?>"></script>
</body>
</html>
