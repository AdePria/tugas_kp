<?php
include "db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // 1. untuk Cek apakah email sudah ada
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        // Email sudah dipakai
        $message = "<div class='msg error'>Email sudah terdaftar. Silakan gunakan email lain.</div>";
    } else {
        // 2. Insert user baru
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $username, $email, $password);

        if ($stmt->execute()) {
            $message = "<div class='msg ok'>Registrasi berhasil. <a class='link' href='login.php'>Login</a></div>";
        } else {
            $message = "<div class='msg error'>Registrasi gagal: " . htmlspecialchars($stmt->error) . "</div>";
        }
        $stmt->close();
    }

    $check->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">
</head>
<body>
  <div class="card">
    <h1>Register</h1>
    <p class="lead">Buat akun baru untuk melanjutkan</p>

     <!-- notif untuk Pesan sukses/gagal -->
    <?php if (!empty($message)) echo $message; ?>

    <form method="POST" class="form-row">
      <label>Username
        <input class="input" type="text" name="username" required>
      </label>

      <label>email
        <input class="input" type="email" name="email" required>
      </label>

      <label>Password
        <input class="input" type="password" name="password" required>
      </label>

      <button type="submit" class="btn">Register</button>
    </form>

   

    <div class="row-actions">
      <small>Sudah punya akun?</small>
      <a class="link" href="login.php">Login</a>
    </div>
  </div>
</body>
</html>
