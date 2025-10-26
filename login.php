<?php
// login.php
require_once 'config.php';
require_once 'vendor/autoload.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$client = new Google_Client();
$client->setClientId($googleClientID);
$client->setClientSecret($googleClientSecret);
$client->setRedirectUri($googleRedirectURI);
$client->addScope('email');
$client->addScope('profile');

$login_url = $client->createAuthUrl();

// Handle manual login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check user in database
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_verified = 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $password === $user['password']) { // Plain text password check
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header('Location: home.php');
        exit;
    } else {
        $error = 'Invalid credentials or email not verified';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
<h2>Login</h2>

<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

<!-- Google Login Button -->
<a href="<?php echo $login_url; ?>">Login with Google</a>

<hr>

<!-- Manual Login Form -->
<h3>Or Login with Email</h3>
<form method="POST">
    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

<p><a href="forgot_password.php">Forgot Password?</a></p>
<p>Don't have an account? <a href="register.php">Register here</a></p>

</body>
</html>