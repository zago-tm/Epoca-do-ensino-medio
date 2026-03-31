<?php
$host = "localhost:3306"; // Endereço do servidor do db
$user = "root"; // Nome do usuário do db
$senha = ""; // Senha do usuário
$banco = "md3i2"; // Nome do banco de dados

$conn = mysqli_connect($host, $user, $senha, $banco); // Conexão com o MySQL

if(!$conn){
    die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
}
?>