<?php     
require_once "conexao.php";// incluir o arquivo ne conexão com db
?>
<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Document</title>
     <link rel="stylesheet" href="mainj.css">
</head>
<body>
     <div class="container">
     <?php
     if($_SERVER["REQUEST_METHOD"] == "POST"){
          $nome = $conn->real_scape_string[($_POST["nome"])];
          $email = $conn->real_scape_string[($_POST("email"))];
          $idade = (int)$_POST["idade"];

          //montnado a consulta SQL para inserir dados no banco
          $sql = "INSERT INTO usuarios(nomes,email,idade) VALEUES ('$nome,$email,$idade')";
    
          //consulta no banco de dados
          if($conn->query ($sql) === TRUE){
               echo "<h1>cadastro realizado</h1>";
               echo "<p><strong>Nome:</strong>$nome</p>";
               echo "<p><strong>Email:</strong>$email</p>";
               echo "<p><strong>Idade:</strong>$idade</p>";
          }else{
               echo"<h1>Erro ao cadastrar</h1>";
               echo "<p>".$conn->error."</p>";
          }
     }else{
               echo "<p> Acesso inválido.</p>";
          }
     ?>
     <a href="index.html"><button>Voltar</button></a>
     </div>
</body>
</html>