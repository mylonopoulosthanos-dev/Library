<?php
session_start();
include "db.php";

$errors = array();
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $role     = $_POST['role'];
    $code     = trim($_POST['code']);

    // Έλεγχοι στον server
    if (strlen($username) < 3) {
        $errors[] = "Το username πρέπει να έχει τουλάχιστον 3 χαρακτήρες.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Το email δεν είναι έγκυρο.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Το password πρέπει να έχει τουλάχιστον 6 χαρακτήρες.";
    }

    // Έλεγχος ειδικού κωδικού ανάλογα με τον ρόλο
    if ($role == "1") {
        if ($code != "MEMB2026") {
            $errors[] = "Λάθος κωδικός εγγραφής για μέλος.";
        }
    } else if ($role == "2") {
        if ($code != "LIBR2026") {
            $errors[] = "Λάθος κωδικός εγγραφής για βιβλιοθηκονόμο.";
        }
    } else {
        $errors[] = "Επιλέξτε ρόλο.";
    }

    // Έλεγχος αν υπάρχει ήδη το username ή το email
    if (count($errors) == 0) {
        $stmt = mysqli_prepare($conn, "SELECT user_id FROM users WHERE username = ? OR email = ?");
        mysqli_stmt_bind_param($stmt, "ss", $username, $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($result) > 0) {
            $errors[] = "Το username ή το email υπάρχει ήδη.";
        }
    }

    // Αν όλα είναι σωστά, αποθήκευση του χρήστη
    if (count($errors) == 0) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password, role_id) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssi", $username, $email, $hash, $role);
        mysqli_stmt_execute($stmt);
        $success = "Η εγγραφή έγινε με επιτυχία! Μπορείτε να συνδεθείτε.";
    }
}

include "header.php";
?>

<div class="box box-small">
    <h1>Εγγραφή</h1>

    <?php
    foreach ($errors as $error) {
        echo "<p class='error'>$error</p>";
    }
    if ($success != "") {
        echo "<p class='success'>$success</p>";
    }
    ?>

    <form method="post" action="register.php" onsubmit="return checkRegister()">
        <label>Username</label>
        <input type="text" name="username" id="username">

        <label>Email</label>
        <input type="text" name="email" id="email">

        <label>Password</label>
        <input type="password" name="password" id="password">

        <label>Ρόλος</label>
        <select name="role" id="role">
            <option value="">-- Επιλέξτε --</option>
            <option value="1">Μέλος</option>
            <option value="2">Βιβλιοθηκονόμος</option>
        </select>

        <label>Ειδικός κωδικός εγγραφής</label>
        <input type="text" name="code" id="code">

        <p class="error" id="js-error"></p>

        <button type="submit" class="btn">Εγγραφή</button>
    </form>

    <p>Έχετε ήδη λογαριασμό; <a href="login.php">Σύνδεση</a></p>
</div>

<?php include "footer.php"; ?>
