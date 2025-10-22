<?php
include 'conexao.php';

$sql = "SELECT * FROM passageiro";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Lista de Passageiros</title>
  <style>
    body {
      background-color: #f2f2f2;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
    }

    h1 {
      text-align: center;
      color: #2c3e50;
      font-size: 2.5rem;
      margin-top: 40px;
      margin-bottom: 30px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
      letter-spacing: 1px;
    }

    .table-container {
      max-width: 900px;
      margin: 0 auto 50px auto;
      background: #fff;
      padding: 25px 30px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 1rem;
    }

    thead {
      background-color: #2980b9;
      color: white;
    }

    th, td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    tbody tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    tbody tr:hover {
      background-color: #f1f1f1;
    }

    .btn-primary {
      background-color: #2980b9;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 6px;
      font-size: 1.1rem;
      font-weight: 700;
      text-decoration: none;
      cursor: pointer;
      display: inline-block;
      transition: background-color 0.3s ease;
      margin-bottom: 20px;
    }

    .btn-primary:hover {
      background-color: #3498db;
    }

    .button-container {
      text-align: center;
      margin-top: 20px;
    }

    .action-links a {
      margin-right: 10px;
      text-decoration: none;
      font-weight: bold;
    }

    .edit-link {
      color: #2980b9;
    }

    .delete-link {
      color: red;
    }
  </style>
</head>
<body>

  <h1>Lista de Passageiros</h1>

  <div class="table-container">
    <a class="btn-primary" href="form_passageiro.php">Cadastrar novo passageiro</a>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>CPF</th>
          <th>Nacionalidade</th>
          <th>Telefone</th>
          <th>Ações</th> <!-- NOVO -->
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
            echo "<td>" . htmlspecialchars($row['cpf']) . "</td>";
            echo "<td>" . htmlspecialchars($row['nacionalidade']) . "</td>";
            echo "<td>" . htmlspecialchars($row['telefone']) . "</td>";
            echo "<td class='action-links'>";
            echo "<a class='edit-link' href='editar_passageiro.php?id=" . $row['id'] . "'>Editar</a>";
            echo "<a class='delete-link' href='excluir_passageiro.php?id=" . $row['id'] . "' onclick=\"return confirm('Tem certeza que deseja excluir este passageiro?');\">Excluir</a>";
            echo "</td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='6'>Nenhum passageiro cadastrado.</td></tr>";
        }
        $conn->close();
        ?>
      </tbody>
    </table>

    <div class="button-container">
      <a class="btn-primary" href="index.php">Voltar para a Lista</a>
    </div>
  </div>

</body>
</html>
