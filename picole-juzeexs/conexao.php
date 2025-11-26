<?php
$host = 'localhost';
$usuario = 'root';
$senha = '';
$database = 'fabricadepicole';

$conn = new mysqli($host, $usuario, $senha, $database);

if($conn->connect_error) {
    die("Falha ao conectar: " . $conn->connect_error);
}
// Não colocar echo aqui para não sujar a tela
?>