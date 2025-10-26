<?php
// register.php
require_once 'config.php';
require_once 'send_email.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';

// STEP 1: Send Code
if (isset($_POST['send_code'])) {
    $email = trim($_POST['email']);

    // ✅ Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        $error = "Email already exists, please use another email.";
    } else {
        // generate and store code temporarily in session
        $code = rand(100000, 999999);
        $_SESSION['pending_email'] = $email;
        $_SESSION['pending_code'] = $code;

        sendVerificationEmail($email, $code);
        $_SESSION['code_sent'] = true;
    }
}

// STEP 2: After user enters code + name & password, create account
if (isset($_POST['register'])) {
    $name  = trim($_POST['name']);
    $email = $_SESSION['pending_email'] ?? '';
    $pass  = $_POST['password'];
    $input_code = trim($_POST['verification_code']);

    // ✅ Password checks
    if (strlen($pass) < 7) {
        $error = "Password must be at least 7 characters long.";
    } elseif (!preg_match('/[A-Z]/', $pass)) {
        $error = "Password must contain at least one uppercase letter.";
    } elseif (!preg_match('/[0-9]/', $pass)) {
        $error = "Password must contain at least one number.";
    } elseif ($email && $input_code == ($_SESSION['pending_code'] ?? '')) {

        // insert into DB
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, is_verified) VALUES (?, ?, ?, 1)");
        $stmt->execute([$name, $email, $pass]);

        // clear after success
        unset($_SESSION['pending_email'], $_SESSION['pending_code'], $_SESSION['code_sent']);
        header('Location: login.php');
        exit;
    } else {
        $error = 'Invalid or expired verification code';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
        }
        form {
            margin-bottom: 20px;
        }
        button, .link-button {
            padding: 10px 15px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }
        button:hover, .link-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
<h2>Register</h2>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

<?php if (!isset($_SESSION['code_sent'])): ?>
<form method="POST">
    <label>Email</label><br>
    <input type="email" name="email" required><br><br>
    <button type="submit" name="send_code">Send Code</button>
</form>
<?php else: ?>
<form method="POST">
    <label>Verification Code</label><br>
    <input type="text" name="verification_code" required><br><br>

    <label>Name</label><br>
    <input type="text" name="name" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="register">Register</button>
</form>
<?php endif; ?>

<!-- ✅ "Go to Login" button -->
<a href="login.php" class="link-button">Go to Login</a>

</body>
</html>
