<?php     
require_once "conexao.php"; // incluir o arquivo de conexão com db
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Cadastro</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
     <div class="container">
     <?php
     if ($_SERVER["REQUEST_METHOD"] == "POST") {
          $produto = $conn->real_escape_string($_POST["produto"]);
          $fabricante = $conn->real_escape_string($_POST["fabricante"]);
          $preco = (int)$_POST["preco"];
          $data = (date)$_POST["data"];
          $uf = $conn->real_escape_string($_POST["uf"]);
          $filial = $conn->real_escape_string($_POST["filial"]);

          // Montando a consulta SQL para inserir dados no banco
          $sql = "INSERT INTO users (nome, email, idade) VALUES ('$produto', '$fabricanteracmte', '$preco', '$filial', '$uf', ' )";
    
          // Executando a consulta no banco de dados
          if ($conn->query($sql) === TRUE) {
               echo "<h1>Cadastro realizado</h1>";
               echo "<p><strong>Nome:</strong> $nome</p>";
               echo "<p><strong>Email:</strong> $email</p>";
               echo "<p><strong>Idade:</strong> $idade</p>";
          } else {
               echo "<h1>Erro ao cadastrar</h1>";
               echo "<p>" . $conn->error . "</p>";
          }
     } else {
          echo "<p>Acesso inválido.</p>";
     }
     ?>
     <a href="index.html"><button>Voltar</button></a>
     </div>
</body>
</html>

