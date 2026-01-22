<?php
require 'session.php';
require 'db.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? "")) {
        die("Invalid CSRF token.");
    }

    $email = $_POST['email'] ?? "";
    $password = $_POST['password'] ?? "";

    if (empty($email) || empty($password)) {
        $message = "Invalid email or password";
    } else {

        $stmt = $pdo->prepare("SELECT id, password FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);

        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php");
            exit;
        }

        $message = "Invalid email or password";
    }
}
?>

<form method="POST">
    <h2>Login</h2>
    <br>
    <input type="email" name="email" required>
    <br>
    <br>
    <input type="password" name="password" required>
    <br>
    <br>
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

    <button type="submit">Login</button>
    <br>
    <a href="signup.php">Go to signup</a>

    <p><?= htmlspecialchars($message) ?></p>
</form>
