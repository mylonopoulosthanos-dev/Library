<?php
session_start();

// Αν δεν είναι συνδεδεμένος, πάει στη σελίδα σύνδεσης
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "header.php";
?>

<div class="dashboard">
    <?php include "menu.php"; ?>

    <div class="content">
        <h1>Dashboard</h1>
        <p>Καλώς ήρθες, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
        <p>Διάλεξε μια επιλογή από το μενού.</p>
    </div>
</div>

<?php include "footer.php"; ?>
