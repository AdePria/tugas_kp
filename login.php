<?php
session_start();
include "db.php";

$error = ""; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Email atau password salah.";
        }

        $stmt->close();
    } else {
        $error = "Terjadi kesalahan server.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
</head>
<body>
  <div class="card">
    <h1>Login</h1>

    <?php if (!empty($error)): ?>
      <div class="msg error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="form-row">
      <input type="email" name="email" class="input" placeholder="Email" required>
      <input type="password" name="password" class="input" placeholder="Password" required>
      <button type="submit" class="btn">Sign in</button>
    </form>
  
    <div class="footer">
      Belum punya akun? <a href="register.php" class="link">Register</a>
    </div>
  </div>
</body>
</html>
