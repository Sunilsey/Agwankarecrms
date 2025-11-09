<?php
session_start();
include('db_connect.php'); // make sure the path is correct

if (isset($_POST['save_img'])) {

    // Collect and sanitize inputs
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    // Handle file upload
    $file_name = $_FILES['evidence']['name'] ?? '';
    $tmp_name = $_FILES['evidence']['tmp_name'] ?? '';
    $upload_dir = "uploads/";

    // Create uploads folder if it doesn't exist
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $new_name = '';
    if (!empty($file_name)) {
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf', 'docx'];

        // Validate file type
        if (in_array($file_ext, $allowed_ext)) {
            $new_name = uniqid('evidence_', true) . '.' . $file_ext;
            $destination = $upload_dir . $new_name;

            // Move file to uploads folder
            if (!move_uploaded_file($tmp_name, $destination)) {
                echo "<script>alert('Failed to upload file.');</script>";
                exit;
            }
        } else {
            echo "<script>alert('Invalid file type. Only JPG, PNG, PDF, and DOCX are allowed.');</script>";
            exit;
        }
    }

    // Insert data into database
    $sql = "INSERT INTO complaints (message, address, phone, evidence, status, date_created)
            VALUES ('$message', '$address', '$phone', '$new_name', 'Pending', NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Report submitted successfully!');
                window.location = 'index.php?page=complaint_list';
              </script>";
    } else {
        echo "<script>alert('Database error: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!-- =================== FRONTEND FORM =================== -->
<div class="container-fluid mt-3">
  <h4>Submit a New Complaint / Report</h4>
  <form method="post" enctype="multipart/form-data">
    <div class="form-group mb-3">
      <label class="control-label">Report Message</label>
      <textarea name="message" cols="30" rows="3" class="form-control" placeholder="Describe the incident..." required></textarea>
    </div>

    <div class="form-group mb-3">
      <label class="control-label">Incident Address</label>
      <textarea name="address" cols="30" rows="2" class="form-control" placeholder="Where did it happen?" required></textarea>
    </div>

    <div class="form-group mb-3">
      <label class="control-label">Phone Number</label>
      <input type="tel" name="phone" class="form-control" placeholder="Enter phone number" required>
    </div>

    <div class="form-group mb-3">
      <label class="control-label">Upload Evidence (optional)</label>
      <input type="file" name="evidence" accept=".jpg,.jpeg,.png,.pdf,.docx" class="form-control">
      <small class="text-muted">Accepted formats: JPG, PNG, PDF, DOCX (Max size: 10MB)</small>
    </div>

    <div class="form-group mt-3">
      <button type="submit" name="save_img" class="btn btn-primary btn-sm">Submit Report</button>
      <a href="index.php?page=complaint_list" class="btn btn-secondary btn-sm">Cancel</a>
    </div>
  </form>
</div>

<!-- =================== STYLE =================== -->
<style>
  .container-fluid {
    max-width: 600px;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 8px rgba(0,0,0,0.1);
  }
  h4 {
    margin-bottom: 20px;
    color: #333;
  }
</style>
