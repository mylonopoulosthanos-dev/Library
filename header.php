<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Δημοτική Βιβλιοθήκη</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="navbar">
    <a href="index.php" class="logo">Δημοτική Βιβλιοθήκη</a>
    <div class="nav-buttons">
    <?php if (isset($_SESSION['user_id'])) { ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Αποσύνδεση</a>
    <?php } else { ?>
        <a href="login.php" class="btn">Σύνδεση</a>
        <a href="register.php" class="btn">Εγγραφή</a>
    <?php } ?>
    </div>
</div>