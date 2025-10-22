<?php
include 'conexao.php';

$sql = "SELECT * FROM voo ORDER BY data_saida";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Lista de Voos</title>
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
      background-color: #2980b9;
      padding: 6px 12px;
      font-size: 0.9rem;
      margin-right: 5px;
      border-radius: 6px;
      font-weight: 700;
      color: white;
      text-decoration: none;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .btn-edit:hover {
      background-color: #3498db;
    }

    .btn-delete {
      background-color: #e74c3c;
      padding: 6px 12px;
      font-size: 0.9rem;
      border-radius: 6px;
      font-weight: 700;
      color: white;
      text-decoration: none;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .btn-delete:hover {
      background-color: #c0392b;
    }

    .button-container {
      text-align: center;
      margin-top: 30px;
    }
  </style>
</head>
<body>

  <h1>Lista de Voos</h1>

  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Código</th>
          <th>Origem</th>
          <th>Destino</th>
          <th>Data de Saída</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result->num_rows > 0) {
          while ($voo = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$voo['id']}</td>";
            echo "<td>" . htmlspecialchars($voo['codigo']) . "</td>";
            echo "<td>" . htmlspecialchars($voo['origem']) . "</td>";
            echo "<td>" . htmlspecialchars($voo['destino']) . "</td>";
            echo "<td>{$voo['data_saida']}</td>";
            echo "<td>
                    <a href='editar_voo.php?id={$voo['id']}' class='btn-edit'>Editar</a>
                    <a href='excluir_voo.php?id={$voo['id']}' class='btn-delete' onclick=\"return confirm('Tem certeza que deseja excluir este voo?');\">Excluir</a>
                  </td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='6'>Nenhum voo cadastrado.</td></tr>";
        }

        $conn->close();
        ?>
      </tbody>
    </table>

    <div class="button-container">
      <a class="btn-primary" href="form_voo.php">Cadastrar Novo Voo</a>
      <a class="btn-primary" href="index.php">Voltar ao Menu Principal</a>
    </div>
  </div>

</body>
</html>
