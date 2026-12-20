<?php
// Σύνδεση με τη βάση δεδομένων
$conn = mysqli_connect("localhost", "root", "", "library_db");

if (!$conn) {
    die("Σφάλμα σύνδεσης με τη βάση: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>
