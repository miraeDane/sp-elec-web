<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once 'connect.php';

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['id'])) {
    $dept_id = $_GET['id'];

    $deleteSql = "DELETE FROM departments WHERE deptid = :id";
    $stmt = $conn->prepare($deleteSql);
    $stmt->bindParam(':id', $dept_id);

    if ($stmt->execute()) {
        echo '<script>alert("Department deleted successfully!");';
        echo 'window.location.href = "department-read-display.php";</script>';
    } else {
        echo "Error deleting program!";
    }
} else {
    echo "Invalid request!";
}
?>
