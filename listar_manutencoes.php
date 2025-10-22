<?php
include 'conexao.php';

$sql = "SELECT m.id, m.data_manut, m.tipo_servico, m.responsavel, a.modelo AS aeronave
        FROM manutencao m
        JOIN aeronave a ON m.id_aeronave = a.id
        ORDER BY m.data_manut DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Lista de Manutenções</title>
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
      padding: 8px 14px;
      border: none;
      border-radius: 6px;
      font-size: 0.9rem;
      font-weight: 700;
      text-decoration: none;
      cursor: pointer;
      display: inline-block;
      transition: background-color 0.3s ease;
      margin-right: 5px;
    }
    .btn-primary:hover {
      background-color: #3498db;
    }
    .button-container {
      text-align: center;
      margin-top: 30px;
    }
    .action-buttons {
      white-space: nowrap;
    }
  </style>
</head>
<body>

  <h1>Lista de Manutenções</h1>

  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Aeronave</th>
          <th>Data da Manutenção</th>
          <th>Tipo de Serviço</th>
          <th>Responsável</th>
          <th>Ações</th> <!-- Coluna para botões -->
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>" . htmlspecialchars($row['aeronave']) . "</td>";
            echo "<td>{$row['data_manut']}</td>";
            echo "<td>" . htmlspecialchars($row['tipo_servico']) . "</td>";
            echo "<td>" . htmlspecialchars($row['responsavel']) . "</td>";
            echo "<td class='action-buttons'>
                    <a href='editar_manutencao.php?id={$row['id']}' class='btn-primary'>Editar</a>
                    <a href='excluir_manutencao.php?id={$row['id']}' class='btn-primary' onclick=\"return confirm('Tem certeza que deseja excluir esta manutenção?');\">Excluir</a>
                  </td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='6'>Nenhuma manutenção cadastrada.</td></tr>";
        }
        $conn->close();
        ?>
      </tbody>
    </table>

    <div class="button-container">
      <a href="form_manutencao.php" class="btn-primary">Cadastrar Nova Manutenção</a>
      <a href="index.php" class="btn-primary">Voltar ao Menu Principal</a>
    </div>
  </div>

</body>
</html>
