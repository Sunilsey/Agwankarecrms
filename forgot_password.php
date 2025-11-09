<?php
// ✅ PHPMailer namespaces MUST come before any other PHP code
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ✅ Include PHPMailer files — adjust the path to match your setup
require 'vendor/autoload.php';

// ✅ Now include your DB connection
include('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $query = "SELECT * FROM complainants WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // Generate a reset token & expiry
        $token = bin2hex(random_bytes(50));
        $expiry = date("Y-m-d H:i:s", strtotime('+1 hour'));

        // ✅ Correct SQL syntax (fully quoted)
        $update_sql = "UPDATE complainants 
                       SET reset_token='$token', reset_expiry='$expiry' 
                       WHERE email='$email'";
        mysqli_query($conn, $update_sql);

        $reset_link = "http://localhost/crms/reset_password.php?token=$token";
        $subject = "CRMS Password Reset Request";
        $message = "Hello,\n\nClick the link below to reset your password:\n\n$reset_link\n\nThis link expires in 1 hour.";

        // Setup PHPMailer
        $mail = new PHPMailer(true);
        try {
            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'momohlinus@googlemail.com'; // 🔹 your Gmail
            $mail->Password = 'ybysk mqst ydjy espw';  // 🔹 Gmail App Password (not your login password)
          $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

            // Email info
            $mail->setFrom('yourgmail@gmail.com', 'CRMS Support');
            $mail->addAddress($email);
            $mail->Subject = $subject;
            $mail->Body = $message;

            $mail->send();
            echo "<p style='color:green;'>✅ Password reset link sent to your email!</p>";
        } catch (Exception $e) {
            echo "<p style='color:orange;'>⚠️ Email sending failed (probably local test mode).<br>
                  You can still use this link:<br>
                  <a href='$reset_link'>$reset_link</a></p>";
        }
    } else {
        echo "<p style='color:red;'>❌ Email not found.</p>";
    }
}
?>

<!-- Simple HTML Form -->
<form method="post" style="max-width:400px;margin:auto;padding:20px;border:1px solid #ddd;border-radius:10px;">
  <h3>Forgot Password</h3>
  <p>Enter your email address below and we’ll send a password reset link.</p>
  <input type="email" name="email" placeholder="Enter your email" required 
         style="width:100%;padding:10px;margin:10px 0;border-radius:5px;border:1px solid #ccc;">
  <button type="submit" 
          style="background:#007bff;color:white;padding:10px 15px;border:none;border-radius:5px;cursor:pointer;">
          Send Reset Link
  </button>
</form>
