<?php
include 'conexao.php';

$sql = "SELECT * FROM aeronave";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Lista de Aeronaves</title>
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
      margin-top: 20px;
    }

    .btn-primary:hover {
      background-color: #3498db;
    }

    .btn-edit {
      background-color: #27ae60;
      padding: 6px 12px;
      font-size: 0.9rem;
      border-radius: 4px;
      margin-right: 5px;
    }

    .btn-edit:hover {
      background-color: #2ecc71;
    }

    .btn-delete {
      background-color: #c0392b;
      padding: 6px 12px;
      font-size: 0.9rem;
      border-radius: 4px;
    }

    .btn-delete:hover {
      background-color: #e74c3c;
    }

    .button-container {
      text-align: center;
      margin-top: 30px;
    }
  </style>
</head>
<body>

  <h1>Lista de Aeronaves</h1>

  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Modelo</th>
          <th>Capacidade</th>
          <th>Fabricante</th>
          <th>Ano de Fabricação</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['modelo']) . "</td>";
            echo "<td>" . $row['capacidade'] . "</td>";
            echo "<td>" . htmlspecialchars($row['fabricante']) . "</td>";
            echo "<td>" . $row['ano_fabricacao'] . "</td>";
            echo "<td>";
            echo "<a class='btn-primary btn-edit' href='editar_aeronave.php?id=" . $row['id'] . "'>Editar</a>";
            echo "<a class='btn-primary btn-delete' href='excluir_aeronave.php?id=" . $row['id'] . "' onclick=\"return confirm('Tem certeza que deseja excluir esta aeronave?');\">Excluir</a>";
            echo "</td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='6'>Nenhuma aeronave cadastrada.</td></tr>";
        }
        $conn->close();
        ?>
      </tbody>
    </table>

    <div class="button-container">
      <a class="btn-primary" href="form_aeronave.php">Cadastrar Nova Aeronave</a>
      <a class="btn-primary" href="index.php">Voltar ao Menu Principal</a>
    </div>
  </div>

</body>
</html>
