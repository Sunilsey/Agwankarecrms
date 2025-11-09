<?php
$servername = "localhost";
$username = "root";
$password = "";  // leave empty unless you set one in phpMyAdmin
$dbname = "crms_db"; // <-- change this to your actual database name

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
}
echo "✅ Connected successfully to database: " . $dbname;
?>
