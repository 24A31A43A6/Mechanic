<?php
/**
 * insert.php - Form Handling File
 * This file processes the POST data from contact and booking forms.
 */

// Include database connection
require_once 'db.php';

// Check if form is submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Collect and sanitize data
    // We use mysqli_real_escape_string to prevent basic SQL injection
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $message_raw = mysqli_real_escape_string($conn, $_POST['message']);
    
    // Handle optional fields from booking form (date and service)
    // We'll append them to the message if they exist to fit the user's schema
    $service = isset($_POST['service']) ? mysqli_real_escape_string($conn, $_POST['service']) : '';
    $date = isset($_POST['date']) ? mysqli_real_escape_string($conn, $_POST['date']) : '';
    
    $final_message = $message_raw;
    if (!empty($service) || !empty($date)) {
        $final_message = "Service: $service | Date: $date | Details: " . $message_raw;
    }

    // 2. Backend Validation (ensure required fields are not empty)
    if (empty($name) || empty($phone) || empty($message_raw)) {
        echo "<script>alert('Please fill in all required fields.'); window.history.back();</script>";
        exit;
    }

    // 3. Insert data into MySQL table
    // Table: bookings (id, name, phone, message, created_at)
    $sql = "INSERT INTO bookings (name, phone, message) VALUES ('$name', '$phone', '$final_message')";

    if ($conn->query($sql) === TRUE) {
        // 4. Success Handling: Redirect to thankyou.html
        header("Location: thankyou.html");
        exit();
    } else {
        // Error handling
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close connection
    $conn->close();
} else {
    // If someone tries to access this file directly without POST
    header("Location: index.html");
    exit();
}
?>
