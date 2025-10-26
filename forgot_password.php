<?php
// forgot_password.php
require_once 'config.php';
require_once 'send_email.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    // Check if email exists and is verified
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_verified = 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Generate 6-digit reset code
        $reset_code = rand(100000, 999999);

        // Store reset code in database
        $stmt = $pdo->prepare("UPDATE users SET reset_code = ? WHERE email = ?");
        $stmt->execute([$reset_code, $email]);

        // Send email
        if (sendVerificationEmail($email, $reset_code)) {
            $_SESSION['reset_email'] = $email;
            header('Location: reset_verify.php');
            exit;
        } else {
            $error = "Failed to send reset code. Please try again.";
        }

    } else {
        $error = "No verified account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
</head>
<body>
<h2>Forgot Password</h2>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<?php if (!empty($success)) echo "<p style='color:green;'>$success</p>"; ?>

<form method="POST">
    <label>Enter your email address</label><br>
    <input type="email" name="email" required><br><br>
    <button type="submit">Send Reset Code</button>
</form>

<p><a href="login.php">Back to login</a></p>
</body>
</html>