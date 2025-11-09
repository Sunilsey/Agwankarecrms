<?php
session_start();
include 'db_connect.php'; // make sure this sets $conn as mysqli connection

// Initialize variables to avoid 'undefined variable' warnings
$error = '';
$success = '';
$token = '';
$email = '';

// Get token from GET or POST (support both)
if (isset($_GET['token'])) {
    $token = trim($_GET['token']);
} elseif (isset($_POST['token'])) {
    $token = trim($_POST['token']);
}

// If no token provided, show message
if (empty($token)) {
    $error = "Invalid or missing password reset token.";
} else {
    // Lookup user by token and expiry
    $token_esc = mysqli_real_escape_string($conn, $token);
    $qry = $conn->query("SELECT * FROM complainants WHERE reset_token = '$token_esc' AND reset_expiry IS NOT NULL AND reset_expiry > NOW() LIMIT 1");

    if (!$qry) {
        $error = "Database error. Please try again later.";
    } elseif ($qry->num_rows == 0) {
        $error = "The reset link is invalid or has expired.";
    } else {
        $row = $qry->fetch_assoc();
        $email = $row['email']; // we have the user's email now

        // If form submitted to set new password
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
            $pw = isset($_POST['password']) ? $_POST['password'] : '';
            $pw2 = isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '';

            // Basic validation
            if (empty($pw) || empty($pw2)) {
                $error = "Please enter and confirm your new password.";
            } elseif ($pw !== $pw2) {
                $error = "Passwords do not match.";
            } elseif (strlen($pw) < 6) {
                $error = "Password must be at least 6 characters.";
            } else {
                // All good — hash using MD5 (per your preference)
                $new_password = md5($pw);

                // Protect against SQL injection
                $new_password_esc = mysqli_real_escape_string($conn, $new_password);
                $email_esc = mysqli_real_escape_string($conn, $email);

                // Update password and clear token/expiry
                $update_sql = "UPDATE complainants 
                               SET password = '$new_password_esc', reset_token = NULL, reset_expiry = NULL 
                               WHERE email = '$email_esc' LIMIT 1";
                if ($conn->query($update_sql)) {
                    $success = "Your password has been reset successfully. You can now <a href='index.php'>login</a>.";
                    // Optionally: destroy token variable so form won't show again
                    $token = '';
                } else {
                    $error = "Failed to update password. Please try again later.";
                }
            }
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Reset Password</title>
  <style>
    body{font-family: Arial, sans-serif; padding:20px;}
    .box{max-width:420px;margin:0 auto;padding:20px;border:1px solid #ddd;border-radius:6px;}
    .error{color:#b00020;margin-bottom:10px;}
    .success{color:#0a7b00;margin-bottom:10px;}
    label{display:block;margin-top:10px;}
    input[type="password"]{width:100%;padding:8px;margin-top:6px;}
    button{margin-top:12px;padding:10px 14px;}
  </style>
</head>
<body>
  <div class="box">
    <h2>Reset Password</h2>

    <?php if (!empty($error)): ?>
      <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
      <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>

    <?php if (empty($success) && empty($error) === false && empty($token)): ?>
      <!-- token was invalid or expired; nothing else to do -->
    <?php elseif (empty($success) && !empty($token)): ?>
      <p>Reset password for: <strong><?php echo htmlspecialchars($email); ?></strong></p>

      <form method="post" action="">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

        <label>New password
          <input type="password" name="password" required>
        </label>

        <label>Confirm new password
          <input type="password" name="password_confirm" required>
        </label>

        <button type="submit" name="reset_password">Set new password</button>
      </form>
    <?php endif; ?>

  </div>
</body>
</html>
