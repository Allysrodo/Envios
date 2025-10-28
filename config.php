<?php
$host = "mysql-nically.alwaysdata.net";
$user = "nically";
$pass = "Misifu123+";
$dbname = "nically_envios";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
