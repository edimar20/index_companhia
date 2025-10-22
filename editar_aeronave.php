<?php
include 'conexao.php';

if (!isset($_GET['id'])) {
    die("ID da aeronave não informado.");
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM aeronave WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Aeronave não encontrada.");
}

$aeronave = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Editar Aeronave</title>
  <style>
    body {
      background-color: #f2f2f2;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 20px;
    }
    h1 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 30px;
    }
    form {
      max-width: 500px;
      margin: 0 auto;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    label {
      display: block;
      margin-bottom: 8px;
      font-weight: bold;
    }
    input[type="text"], input[type="number"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 1rem;
    }
    .btn-primary {
      background-color: #2980b9;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 6px;
      font-size: 1.1rem;
      font-weight: 700;
      cursor: pointer;
      width: 100%;
      transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
      background-color: #3498db;
    }
    .btn-secondary {
      background-color: #7f8c8d;
      color: white;
      padding: 10px 15px;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      display: inline-block;
      margin-top: 10px;
      text-align: center;
    }
    .btn-secondary:hover {
      background-color: #95a5a6;
    }
  </style>
</head>
<body>

  <h1>Editar Aeronave</h1>

  <form action="atualizar_aeronave.php" method="post">
    <input type="hidden" name="id" value="<?= $aeronave['id'] ?>" />

    <label>Modelo:</label>
    <input type="text" name="modelo" required value="<?= htmlspecialchars($aeronave['modelo']) ?>" />

    <label>Capacidade:</label>
    <input type="number" name="capacidade" required value="<?= $aeronave['capacidade'] ?>" />

    <label>Fabricante:</label>
    <input type="text" name="fabricante" required value="<?= htmlspecialchars($aeronave['fabricante']) ?>" />

    <label>Ano de Fabricação:</label>
    <input type="number" name="ano_fabricacao" required value="<?= $aeronave['ano_fabricacao'] ?>" />

    <input class="btn-primary" type="submit" value="Atualizar Aeronave" />
  </form>

  <div style="text-align:center;">
    <a class="btn-secondary" href="listar_aeronaves.php">Voltar para Lista</a>
  </div>

</body>
</html>
