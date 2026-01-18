<?php
session_start();
require_once "config.php";

// Redirect if already logged in
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("Location: index");
    exit;
}

// Initialize variables
$user_login = $user_password = "";
$user_login_err = $user_password_err = $login_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_login = trim($_POST["user_login"] ?? "");
    $user_password = trim($_POST["user_password"] ?? "");

    if (empty($user_login)) $user_login_err = "Please enter your username or email.";
    if (empty($user_password)) $user_password_err = "Please enter your password.";

    if (empty($user_login_err) && empty($user_password_err)) {
        $sql = "SELECT id, username, password FROM users WHERE username = ? OR email = ?";
        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "ss", $user_login, $user_login);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) == 1) {
                mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password);
                mysqli_stmt_fetch($stmt);
                if (password_verify($user_password, $hashed_password)) {
                    $_SESSION["id"] = $id;
                    $_SESSION["username"] = $username;
                    $_SESSION["loggedin"] = true;

                    header("Location: https://ishteharai.org/");
                    exit;
                } else {
                    $login_err = "Invalid username/email or password.";
                }
            } else {
                $login_err = "Invalid username/email or password.";
            }
            mysqli_stmt_close($stmt);
        } else {
            die("Database error: " . mysqli_error($conn));
        }
    }
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login | Ishtehar AI</title>
<link rel="icon" href="favicon.png">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<!-- Material Icons -->
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<!-- Materialize CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">

<style>
body {
  font-family: 'Inter', sans-serif;
  background: linear-gradient(135deg, #121212, #1e1e1e);
  min-height: 100vh;
  display: flex;
  flex-direction: column; /* 👈 ADD THIS */
  justify-content: center;
  align-items: center;
  padding: 20px;
  color: #e0e0e0;
}


/* Logo */
.logo {
  text-align: center;
  margin-bottom: 30px;
}

.logo img {
  height: 80px;
}

/* Card */
.login-card {
  position: relative;
  background: #1e1e1e;
  border-radius: 18px;
  padding: 40px 30px;
  width: 100%;
  max-width: 400px;
  box-shadow: 0 12px 24px rgba(0,0,0,0.6);
  overflow: hidden;
  transition: transform 0.35s ease, box-shadow 0.35s ease;
}

.login-card::before {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: 18px;
  background: linear-gradient(120deg, #90caf9, #ffffff, #90caf9);
  opacity: 0;
  filter: blur(20px);
  transform: scale(1.05);
  transition: opacity 0.35s ease;
  pointer-events: none;
  z-index: 0;
}

.login-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 22px 45px rgba(0,0,0,0.5);
}

.login-card:hover::before {
  opacity: 0.2;
}

/* Form Inputs */
.input-field input[type=text],
.input-field input[type=password] {
  background: #2b2b2b;
  border-radius: 8px;
  padding: 10px 12px;
  color: #e0e0e0;
}

.input-field input[type=text]:focus,
.input-field input[type=password]:focus {
  border-bottom: 1px solid #90caf9 !important;
  box-shadow: 0 1px 0 0 #90caf9 !important;
  color: #fff;
}

.input-field label {
  color: #b0b0b0;
}

.input-field label.active {
  color: #90caf9;
}

.password-toggle {
  position: absolute;
  right: 12px;
  top: 14px;
  cursor: pointer;
  color: #b0b0b0;
  user-select: none;
  transition: color 0.25s ease;
}

.password-toggle:hover {
  color: #90caf9;
}

/* Submit Button */
.btn-login {
  background: #90caf9;
  color: #121212;
  width: 100%;
  border-radius: 10px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.btn-login:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(144,202,249,0.5);
}

/* Error Messages */
.alert {
  background: #e53935 !important;
  color: #fff !important;
  border-radius: 8px;
  padding: 10px 15px;
  margin-bottom: 20px;
}

/* Links */
a {
  color: #90caf9;
}

</style>
</head>
<body>

<div class="logo">
  <a href="https://ishteharai.org/">
  <img src="assets/ishteharailogo.svg" alt="Ishtehar AI Logo"></a>
</div>

<div class="login-card z-depth-2">

  <?php if ($login_err): ?>
  <div class="alert">
    <?= htmlspecialchars($login_err) ?>
  </div>
  <?php endif; ?>

  <form method="post">
    <div class="input-field">
      <input id="user_login" type="text" name="user_login" value="<?= htmlspecialchars($user_login) ?>">
      <label for="user_login">Username or Email</label>
      <?php if($user_login_err): ?><span class="helper-text red-text"><?= htmlspecialchars($user_login_err) ?></span><?php endif; ?>
    </div>

    <div class="input-field" style="position: relative;">
  <input id="user_password" type="password" name="user_password">
  <label for="user_password">Password</label>

  <!-- Eye Icon -->
  <i class="material-icons password-toggle" onclick="togglePassword()">
    visibility
  </i>

  <?php if($user_password_err): ?>
    <span class="helper-text red-text"><?= htmlspecialchars($user_password_err) ?></span>
  <?php endif; ?>
</div>


    <button type="submit" class="btn btn-login">Login</button>
  </form>
</div>
<script>
function togglePassword() {
  const input = document.getElementById("user_password");
  const icon = document.querySelector(".password-toggle");

  if (input.type === "password") {
    input.type = "text";
    icon.textContent = "visibility_off";
  } else {
    input.type = "password";
    icon.textContent = "visibility";
  }
}
</script>


<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

</body>
</html>
