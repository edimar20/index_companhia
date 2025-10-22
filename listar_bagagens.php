<?php
include 'conexao.php';

// Buscar bagagens + nome do passageiro
$sql = "SELECT b.id, b.peso, b.tipo, b.codigo_etiqueta, p.nome AS passageiro
        FROM bagagem b
        JOIN passageiro p ON b.id_passageiro = p.id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Lista de Bagagens</title>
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
      vertical-align: middle;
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
      padding: 8px 15px;
      border: none;
      border-radius: 6px;
      font-size: 0.9rem;
      font-weight: 700;
      text-decoration: none;
      cursor: pointer;
      display: inline-block;
      transition: background-color 0.3s ease;
      text-align: center;
      margin: 2px;
    }

    .btn-primary:hover {
      background-color: #3498db;
    }

    .btn-edit {
      background-color: #3498db;
    }

    .btn-edit:hover {
      background-color: #5dade2;
    }

    .btn-delete {
      background-color: #e74c3c;
    }

    .btn-delete:hover {
      background-color: #ec7063;
    }

    .button-container {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-top: 30px;
    }
  </style>
</head>
<body>

  <h1>Lista de Bagagens</h1>

  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Passageiro</th>
          <th>Peso (kg)</th>
          <th>Tipo</th>
          <th>Código da Etiqueta</th>
          <th>Editar</th>
          <th>Excluir</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            $id = $row['id'];
            echo "<tr>";
            echo "<td>{$id}</td>";
            echo "<td>" . htmlspecialchars($row['passageiro']) . "</td>";
            echo "<td>{$row['peso']}</td>";
            echo "<td>" . htmlspecialchars($row['tipo']) . "</td>";
            echo "<td>" . htmlspecialchars($row['codigo_etiqueta']) . "</td>";
            echo "<td><a class='btn-primary btn-edit' href='editar_bagagem.php?id={$id}'>Editar</a></td>";
            echo "<td><a class='btn-primary btn-delete' href='excluir_bagagem.php?id={$id}' onclick=\"return confirm('Tem certeza que deseja excluir esta bagagem?');\">Excluir</a></td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='7'>Nenhuma bagagem cadastrada.</td></tr>";
        }

        $conn->close();
        ?>
      </tbody>
    </table>

    <div class="button-container">
      <a class="btn-primary" href="form_bagagem.php">Cadastrar Nova Bagagem</a>
      <a class="btn-primary" href="index.php">Voltar ao Menu Principal</a>
    </div>
  </div>

</body>
</html>
