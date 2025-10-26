<?php
// reset_verify.php
require_once 'config.php';

// if no pending reset email, user must restart
if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit;
}

$email = $_SESSION['reset_email'];
$error = "";

// If user submitted code
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input_code = trim($_POST['verification_code']);

    // Check if code matches user
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND reset_code = ?");
    $stmt->execute([$email, $input_code]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Code verified - allow password reset
        $_SESSION['allow_password_reset'] = true;
        header("Location: new_password.php");
        exit;
    } else {
        $error = "Invalid or expired code.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify Reset Code</title>
</head>
<body>
<h2>Enter Reset Code</h2>
<?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    <label>Verification Code</label><br>
    <input type="text" name="verification_code" required><br><br>
    <button type="submit">Verify</button>
</form>

</body>
</html>
