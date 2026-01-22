<?php
require 'session.php';
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? "";

    if (!$email) {
        $message = "Invalid email format.";
    } elseif (empty($password) || strlen($password) < 6) {
        $message = "Password must be at least 6 characters.";
    } else {

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (:email, :password)");

        try {
            $stmt->execute([
                ':email' => $email,
                ':password' => $hashed
            ]);
            $message = "Signup successful. You can login now.";
        } catch (PDOException $e) {
            $message = "Account creation failed.";
        }
    }
}
?>

<form method="POST">
    <h2>Signup</h2>
    <br>
    <br>
    <input type="email" name="email" required>
    <br>
    <br>
    <input type="password" name="password" required>
    <br>
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
    <br>
    <br>
    <button type="submit">Signup</button>
    <br>
    <br>
    <a href="login.php">Go to login</a>

    <p><?= htmlspecialchars($message) ?></p>
</form>
