<?php include 'conexao.php'; ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Usuários</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Cadastro de Usuários</h2>

<form action="salvar.php" method="post">
  <label>Nome:</label><br>
  <input type="text" name="nome" required><br><br>

  <label>Email:</label><br>
  <input type="email" name="email" required><br><br>

  <button type="submit">Cadastrar</button>
</form>

<hr>

<h3>Usuários cadastrados:</h3>

<table border="1" cellpadding="10">
  <tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Email</th>
  </tr>

  <?php
    // Busca e exibe todos os registros da tabela
    $sql = "SELECT * FROM usuarios ORDER BY id DESC";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nome']}</td>
                <td>{$row['email']}</td>
              </tr>";
    }
  ?>
</table>

</body>
</html>