<?php
require_once "conexao.php";

// Consulta ao banco de dados
$sql = "SELECT id, nome, email, idade FROM users";
$result = $conn->query($sql);

if (!$result) {
    die("Erro ao consultar: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Lista de Cadastro</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
     <div class="container">
          <h1>Usuários Cadastrados</h1>
          <table>
               <tr>
                    <th>ID</th>
                    <th>Produto</th>
                    <th>Fabricante</th>
                    <th>Filial</th>
                    <th>UF</th>
                    <th>Preço</th>
                    <th>Validade</th>
               </tr>
               <!-- Laço para iterar sobre os registros -->
               <?php while ($row = $result->fetch_assoc()): ?>
               <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['']) ?></td>
                    <td><?= htmlspecialchars($row['']) ?></td>
                    <td><?= $row['idade'] ?></td>
               </tr>
               <?php endwhile; ?>
          </table>
          <a href="index.html"><button>Voltar</button></a>
     </div>
</body>
</html>

