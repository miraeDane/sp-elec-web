<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
require_once 'connect.php';

$collegeSQL = "SELECT * FROM colleges";
$prep = $conn->prepare($collegeSQL);
$prep->execute();
$collegeresult = $prep->fetchAll(PDO::FETCH_ASSOC);


$programSQL = "SELECT * FROM programs";
$stmt = $conn->prepare($programSQL);
$stmt->execute();
$programresult = $stmt->fetchAll(PDO::FETCH_ASSOC);


$deptSQL = "SELECT * FROM departments";
$stmt = $conn->prepare($deptSQL);
$stmt->execute();
$deptresult = $stmt->fetchAll(PDO::FETCH_ASSOC);

$studentSQL = "SELECT * FROM students";
$stmt = $conn->prepare($studentSQL);
$stmt->execute();
$studentresult = $stmt->fetchAll(PDO::FETCH_ASSOC);

$data = [
    'collegeresult' => $collegeresult,
    'programsresult' => $programresult,
    'departmentsresult' => $deptresult,
    'student' => $studentresult

];

header('Content-Type: application/json');
echo json_encode($data);

?>