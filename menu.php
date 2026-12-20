<?php
// Μενού του dashboard. Εμφανίζεται διαφορετικό μενού ανάλογα με τον ρόλο.
// role_id = 1 -> Μέλος, role_id = 2 -> Βιβλιοθηκονόμος
?>
<div class="menu">
    <h1><a href="index.php">Αρχική </a></h1>
    <p>Χρήστης: <b><?php echo htmlspecialchars($_SESSION['username']); ?></b></p>

    <?php if ($_SESSION['role_id'] == 1) { ?>
        <p>Ρόλος: Μέλος</p>
        <a href="catalog.php">Κατάλογος βιβλίων</a>
        <a href="my_reservations.php">Οι κρατήσεις μου</a>
        <a href="my_loans.php">Οι δανεισμοί μου</a>
    <?php } else { ?>
        <p>Ρόλος: Βιβλιοθηκονόμος</p>
        <a href="manage_books.php">Διαχείριση βιβλίων</a>
        <a href="manage_reservations.php">Διαχείριση κρατήσεων</a>
        <a href="manage_loans.php">Διαχείριση δανεισμών</a>
    <?php } ?>
</div>
