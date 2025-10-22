<?php
include 'conexao.php';

if (!isset($_GET['id'])) {
    header('Location: listar_voos.php');
    exit;
}

$id = intval($_GET['id']);

// Buscar voo para preencher o formulário
$sql = "SELECT * FROM voo WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo "Voo não encontrado.";
    exit;
}

$voo = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = $conn->real_escape_string($_POST['codigo']);
    $origem = $conn->real_escape_string($_POST['origem']);
    $destino = $conn->real_escape_string($_POST['destino']);
    $data_saida = $conn->real_escape_string($_POST['data_saida']);

    $updateSql = "UPDATE voo SET 
        codigo = '$codigo',
        origem = '$origem',
        destino = '$destino',
        data_saida = '$data_saida'
        WHERE id = $id";

    if ($conn->query($updateSql) === TRUE) {
        header('Location: listar_voos.php');
        exit;
    } else {
        echo "Erro ao atualizar voo: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Editar Voo</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f2f2f2;
      padding: 20px;
    }
    .form-container {
      max-width: 500px;
      background: #fff;
      padding: 25px 30px;
      margin: 40px auto;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: 600;
    }
    input[type="text"],
    input[type="date"] {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 1rem;
    }
    .btn-primary {
      margin-top: 25px;
      background-color: #2980b9;
      color: white;
      border: none;
      padding: 12px 20px;
      font-size: 1.1rem;
      font-weight: 700;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
      background-color: #3498db;
    }
    .btn-back {
      display: inline-block;
      margin-top: 20px;
      color: #2980b9;
      text-decoration: none;
      font-weight: 700;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h1>Editar Voo</h1>
    <form method="post">
      <label for="codigo">Código</label>
      <input type="text" id="codigo" name="codigo" value="<?= htmlspecialchars($voo['codigo']) ?>" required>

      <label for="origem">Origem</label>
      <input type="text" id="origem" name="origem" value="<?= htmlspecialchars($voo['origem']) ?>" required>

      <label for="destino">Destino</label>
      <input type="text" id="destino" name="destino" value="<?= htmlspecialchars($voo['destino']) ?>" required>

      <label for="data_saida">Data de Saída</label>
      <input type="date" id="data_saida" name="data_saida" value="<?= $voo['data_saida'] ?>" required>

      <button type="submit" class="btn-primary">Salvar Alterações</button>
    </form>
    <a href="listar_voos.php" class="btn-back">← Voltar para Lista de Voos</a>
  </div>

</body>
</html>
