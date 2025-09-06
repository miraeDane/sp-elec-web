<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once 'connect.php';

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['id'])) {
    $program_id = $_GET['id'];

    $deleteSql = "DELETE FROM programs WHERE progid = :id";
    $stmt = $conn->prepare($deleteSql);
    $stmt->bindParam(':id', $program_id);

    if ($stmt->execute()) {
        echo '<script>alert("Program deleted successfully!");';
        echo 'window.location.href = "program-read-display.php";</script>';
    } else {
        echo "Error deleting program!";
    }
} else {
    echo "Invalid request!";
}
?>
