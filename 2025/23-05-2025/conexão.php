<?php
$host = "localhpost:3306"; // endereço do servidor do db(data base)
$user = "root"; //nome d usuario dp db
$senha =""; //senha do usuario
$baco = "cadastroo"; // nome do banco de dados

$coon = new mysqli($host, $user, $senha, $banco);// coenexão com o SGBDR MySQL

if ($conn -> connet_erro){
     die("falha na conexão".$con->connect_erro);
}



?>