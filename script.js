// Έλεγχος φόρμας εγγραφής
function checkRegister() {
    var username = document.getElementById("username").value.trim();
    var email    = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value;
    var role     = document.getElementById("role").value;
    var code     = document.getElementById("code").value.trim();
    var error    = document.getElementById("js-error");

    if (username.length < 3) {
        error.innerHTML = "Το username πρέπει να έχει τουλάχιστον 3 χαρακτήρες.";
        return false;
    }
    if (email.indexOf("@") == -1 || email.indexOf(".") == -1) {
        error.innerHTML = "Το email δεν είναι έγκυρο.";
        return false;
    }
    if (password.length < 6) {
        error.innerHTML = "Το password πρέπει να έχει τουλάχιστον 6 χαρακτήρες.";
        return false;
    }
    if (role == "") {
        error.innerHTML = "Επιλέξτε ρόλο.";
        return false;
    }
    if (code == "") {
        error.innerHTML = "Συμπληρώστε τον ειδικό κωδικό εγγραφής.";
        return false;
    }
    return true;
}

// Έλεγχος φόρμας σύνδεσης
function checkLogin() {
    var email    = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value;
    var error    = document.getElementById("js-error");

    if (email.indexOf("@") == -1) {
        error.innerHTML = "Το email δεν είναι έγκυρο.";
        return false;
    }
    if (password == "") {
        error.innerHTML = "Συμπληρώστε το password.";
        return false;
    }
    return true;
}