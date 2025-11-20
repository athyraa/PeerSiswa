<?php
if (isset($_SESSION['welcome'])): ?>
    <div class="alert alert-success mt-3">
        <?php echo $_SESSION['welcome']; ?>
    </div>
    <?php unset($_SESSION['welcome']); // Show only once ?>
<?php endif; ?>