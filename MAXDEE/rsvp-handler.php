<?php
// Include database connection file
require_once __DIR__ . '/config/db.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and sanitize form data
    $guest_name = trim($_POST['guest_name']);
    $attending_status = trim($_POST['attending_status']);
    $dietary_notes = trim($_POST['dietary_notes']);

    // Check if required fields are filled
    if (empty($guest_name) || empty($attending_status)) {
        die("⚠️ Please fill in all required fields.");
    }

    try {
        // Prepare SQL statement
        $stmt = $pdo->prepare("INSERT INTO rsvps (guest_name, attending_status, dietary_notes) VALUES (:guest_name, :attending_status, :dietary_notes)");
        
        // Execute the query
        $stmt->execute([
            ':guest_name' => $guest_name,
            ':attending_status' => $attending_status,
            ':dietary_notes' => $dietary_notes
        ]);

        // Redirect to thank-you page
        header("Location: thankyou.html");
        exit();

    } catch (PDOException $e) {
        die("❌ Error saving your RSVP: " . $e->getMessage());
    }
} else {
    // If someone tries to access directly, redirect to form
    header("Location: index.html");
    exit();
}
?>
