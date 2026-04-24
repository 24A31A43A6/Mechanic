<?php
/**
 * submit_review.php - Handles review submissions
 */
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $rating = (int)$_POST['rating'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    if (empty($name) || empty($rating) || empty($comment)) {
        echo "<script>alert('Please fill in all fields.'); window.history.back();</script>";
        exit;
    }

    $sql = "INSERT INTO reviews (name, rating, comment) VALUES ('$name', '$rating', '$comment')";

    if ($conn->query($sql) === TRUE) {
        header("Location: reviews.php?success=1");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
    $conn->close();
}
?>
