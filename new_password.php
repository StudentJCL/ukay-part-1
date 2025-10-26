<?php
// new_password.php
require_once 'config.php';

// User must have verified the reset code
if (!isset($_SESSION['reset_email']) || !isset($_SESSION['allow_password_reset'])) {
    header("Location: forgot_password.php");
    exit;
}

$email = $_SESSION['reset_email'];
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPass = trim($_POST['new_password']);
    $confirmPass = trim($_POST['confirm_password']);

    // Password Validation
    if (strlen($newPass) < 7) {
        $error = "Password must be at least 7 characters long.";
    } elseif (!preg_match('/[A-Z]/', $newPass)) {
        $error = "Password must contain at least one uppercase letter.";
    } elseif (!preg_match('/[0-9]/', $newPass)) {
        $error = "Password must contain at least one number.";
    } elseif ($newPass !== $confirmPass) {
        $error = "Passwords do not match!";
    } else {
        // Update password in database (plain text as per your current structure)
        $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_code = NULL, reset_code_time = NULL WHERE email = ?");
        $stmt->execute([$newPass, $email]);

        // Clear reset sessions
        unset($_SESSION['reset_email']);
        unset($_SESSION['allow_password_reset']);

        // Redirect to login
        header("Location: login.php?reset=success");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Set New Password</title>
</head>
<body>
<h2>Create New Password</h2>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    <label>New Password</label><br>
    <input type="password" name="new_password" required><br><br>

    <label>Confirm Password</label><br>
    <input type="password" name="confirm_password" required><br><br>

    <button type="submit">Save Password</button>
</form>

</body>
</html>
