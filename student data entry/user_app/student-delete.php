<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once 'connect.php';

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['id'])) {
    $student_id = $_GET['id'];

    $deleteSql = "DELETE FROM students WHERE studid = :id";
    $stmt = $conn->prepare($deleteSql);
    $stmt->bindParam(':id', $student_id);

    if ($stmt->execute()) {
        echo '<script>alert("Student deleted successfully!");';
        echo 'window.location.href = "student-read-display.php";</script>';
    } else {
        echo "Error deleting student!";
    }
} else {
    echo "Invalid request!";
}
?>
