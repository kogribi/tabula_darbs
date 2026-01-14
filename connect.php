<?php
$host = "localhost:8889"; 
$user = "root"; 
$pass = "root"; 
$db   = "tabula_users"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>