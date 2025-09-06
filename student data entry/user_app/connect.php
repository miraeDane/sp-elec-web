<?php
// require_once 'usjr.ini';

// $info = parse_ini_file('C:\Codes\sp_elec_web\user_mysql\usjr.ini');

define('db_server','localhost');
define('db_user','root');
define('db_pass','root');
define('db_name','usjr');

$servername = db_server;
$username = db_user;
$password = db_pass;
$dbname = db_name;

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
