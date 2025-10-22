<?php
include 'conexao.php';

if (!isset($_GET['id'])) {
    echo "ID da bagagem não especificado.";
    exit;
}

$id = intval($_GET['id']);

// Se o formulário foi enviado, atualiza os dados
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peso = $_POST['peso'];
    $tipo = $_POST['tipo'];
    $codigo_etiqueta = $_POST['codigo_etiqueta'];
    $id_passageiro = $_POST['id_passageiro'];

    $sql = "UPDATE bagagem SET peso = ?, tipo = ?, codigo_etiqueta = ?, id_passageiro = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssii", $peso, $tipo, $codigo_etiqueta, $id_passageiro, $id);

    if ($stmt->execute()) {
        echo "Bagagem atualizada com sucesso!<br>";
        echo "<a href='listar_bagagens.php'>Voltar para a lista</a>";
        exit;
    } else {
        echo "Erro ao atualizar bagagem: " . $conn->error;
    }
}

// Buscar dados da bagagem para preencher o formulário
$sql = "SELECT * FROM bagagem WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Bagagem não encontrada.";
    exit;
}

$bagagem = $result->fetch_assoc();

// Buscar passageiros para o select
$passageiros_res = $conn->query("SELECT id, nome FROM passageiro ORDER BY nome");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Bagagem</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f2f2f2;
      padding: 30px;
    }
    form {
      max-width: 500px;
      margin: 0 auto;
      background: #fff;
      padding: 25px 30px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
    }
    input[type="text"], select {
      width: 100%;
      padding: 8px;
      margin-bottom: 15px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 1rem;
    }
    input[type="submit"] {
      background-color: #2980b9;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 6px;
      font-weight: 700;
      cursor: pointer;
      font-size: 1.1rem;
      transition: background-color 0.3s ease;
    }
    input[type="submit"]:hover {
      background-color: #3498db;
    }
    .button-container {
      text-align: center;
      margin-top: 20px;
    }
    .btn-primary {
      background-color: #2980b9;
      color: white;
      padding: 10px 16px;
      border: none;
      border-radius: 6px;
      font-weight: 700;
      cursor: pointer;
      font-size: 1rem;
      text-decoration: none;
      display: inline-block;
      transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
      background-color: #3498db;
    }
  </style>
</head>
<body>

<h1>Editar Bagagem</h1>

<form method="POST">
  <label for="peso">Peso (kg):</label>
  <input type="text" id="peso" name="peso" value="<?=htmlspecialchars($bagagem['peso'])?>" required />

  <label for="tipo">Tipo:</label>
  <input type="text" id="tipo" name="tipo" value="<?=htmlspecialchars($bagagem['tipo'])?>" required />

  <label for="codigo_etiqueta">Código da Etiqueta:</label>
  <input type="text" id="codigo_etiqueta" name="codigo_etiqueta" value="<?=htmlspecialchars($bagagem['codigo_etiqueta'])?>" required />

  <label for="id_passageiro">Passageiro:</label>
  <select id="id_passageiro" name="id_passageiro" required>
    <?php while ($passageiro = $passageiros_res->fetch_assoc()): ?>
      <option value="<?= $passageiro['id'] ?>" <?= ($passageiro['id'] == $bagagem['id_passageiro']) ? 'selected' : '' ?>>
        <?= htmlspecialchars($passageiro['nome']) ?>
      </option>
    <?php endwhile; ?>
  </select>

  <input type="submit" value="Salvar Alterações" />
</form>

<div class="button-container">
  <a class="btn-primary" href="listar_bagagens.php">Voltar para a lista</a>
</div>

</body>
</html>
