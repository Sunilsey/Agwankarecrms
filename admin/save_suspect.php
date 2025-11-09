<?php
include 'db_connect.php'; // Ensure you have a valid database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $description = $_POST['description'];
    $crime = $_POST['crime'];
    // Other fields (date_created, description, crime_type) can be retrieved similarly

    // Validate input (e.g., check if required fields are not empty)

    // Insert data into the database
    $sql = "INSERT INTO suspect (name, address, description, crime ) VALUES ('$name', '$address', '$description', '$crime')";
    if ($conn->query($sql) === TRUE) {
        echo 1; // Success
    } else {
        echo 2; // Error (e.g., duplicate entry)
    }
}
?>
