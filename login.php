<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password == "") {
        $error = "Συμπληρώστε σωστά email και password.";
    } else {
        // Βρίσκω τον χρήστη από το email
        $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        // Ελέγχω το password με password_verify
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id']  = $user['role_id'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Λάθος email ή password.";
        }
    }
}

include "header.php";
?>

<div class="box box-small">
    <h1>Σύνδεση</h1>

    <?php if ($error != "") echo "<p class='error'>$error</p>"; ?>

    <form method="post" action="login.php" onsubmit="return checkLogin()">
        <label>Email</label>
        <input type="text" name="email" id="email">

        <label>Password</label>
        <input type="password" name="password" id="password">

        <p class="error" id="js-error"></p>

        <button type="submit" class="btn">Σύνδεση</button>
    </form>

    <p>Δεν έχετε λογαριασμό; </p>
    <p>Κάντε έναν δωρεάν! <a href="register.php">Εγγραφή</a></p>
</div>

<?php include "footer.php"; ?>
