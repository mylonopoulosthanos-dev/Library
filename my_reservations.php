<?php
session_start();

// Μόνο για συνδεδεμένους χρήστες
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "header.php";
?>

<div class="dashboard">
    <?php include "menu.php"; ?>

    <div class="content">
        <?php if ($_SESSION['role_id'] != 1) { ?>
            <!-- Η σελίδα είναι μόνο για μέλη -->
            <h1>Forbidden Action</h1>
            <p class="error">Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p>
        <?php } else { ?>
            <h1>Οι κρατήσεις μου</h1>
            
        <?php } ?>
    </div>
</div>

<?php include "footer.php"; ?>
