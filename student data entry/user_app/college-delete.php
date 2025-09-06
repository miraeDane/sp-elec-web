<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require_once 'connect.php';

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['id'])) {
    $college_id = $_GET['id'];

    $deleteSql = "DELETE FROM colleges WHERE collid = :id";
    $stmt = $conn->prepare($deleteSql);
    $stmt->bindParam(':id', $college_id);

    if ($stmt->execute()) {
        echo '<script>alert("College deleted successfully!");';
        echo 'window.location.href = "college-read-display.php";</script>';
    } else {
        echo "Error deleting college!";
    }
} else {
    echo "Invalid request!";
}
?>
