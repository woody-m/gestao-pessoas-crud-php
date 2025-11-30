<?php
$host = "localhost";
$user = "root";
$pass = "root";
$db = "teste_fullstack";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}
?>
