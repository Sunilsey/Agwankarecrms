<?php
// Assuming you've already established a database connection ($conn)

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['victimId'])) {
    $sanitizedVictimId = intval($_POST['victimId']);

    // Perform the deletion (adjust your SQL query accordingly)
    $deleteQuery = $conn->prepare("DELETE FROM victims WHERE victim_id = ?");
    $deleteQuery->bind_param("i", $sanitizedVictimId);

    if ($deleteQuery->execute()) {
        echo "Victim deleted successfully!";
    } else {
        echo "Error deleting victim.";
    }

    $deleteQuery->close();
} else {
    echo "Invalid request.";
}
?>
