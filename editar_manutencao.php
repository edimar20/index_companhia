<?php
include 'conexao.php';

if (!isset($_GET['id'])) {
    header('Location: listar_manutencoes.php');
    exit;
}

$id = intval($_GET['id']);

// Buscar dados da manutenção para preencher o formulário
$sql = "SELECT m.*, a.modelo AS aeronave_modelo, a.id AS aeronave_id FROM manutencao m
        JOIN aeronave a ON m.id_aeronave = a.id
        WHERE m.id = $id LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo "Manutenção não encontrada.";
    exit;
}

$manutencao = $result->fetch_assoc();

// Buscar todas aeronaves para select
$sqlAeronaves = "SELECT id, modelo FROM aeronave";
$aeronaves = $conn->query($sqlAeronaves);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Atualizar dados
    $id_aeronave = intval($_POST['id_aeronave']);
    $data_manut = $conn->real_escape_string($_POST['data_manut']);
    $tipo_servico = $conn->real_escape_string($_POST['tipo_servico']);
    $responsavel = $conn->real_escape_string($_POST['responsavel']);

    $update = "UPDATE manutencao SET 
                id_aeronave = $id_aeronave,
                data_manut = '$data_manut',
                tipo_servico = '$tipo_servico',
                responsavel = '$responsavel'
               WHERE id = $id";

    if ($conn->query($update) === TRUE) {
        header('Location: listar_manutencoes.php');
        exit;
    } else {
        echo "Erro ao atualizar: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Editar Manutenção</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f2f2f2;
      padding: 20px;
    }
    form {
      max-width: 500px;
      margin: 30px auto;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: 600;
    }
    input, select {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border-radius: 5px;
      border: 1px solid #ccc;
      font-size: 1rem;
    }
    button {
      margin-top: 20px;
      background-color: #2980b9;
      color: white;
      border: none;
      padding: 12px 20px;
      border-radius: 6px;
      font-size: 1.1rem;
      cursor: pointer;
      font-weight: 700;
      width: 100%;
      transition: background-color 0.3s ease;
    }
    button:hover {
      background-color: #3498db;
    }
    .btn-voltar {
      display: block;
      margin-top: 15px;
      text-align: center;
      text-decoration: none;
      color: #2980b9;
      font-weight: 700;
    }
  </style>
</head>
<body>

  <form method="POST" action="">
    <h2>Editar Manutenção #<?= $id ?></h2>

    <label for="id_aeronave">Aeronave</label>
    <select name="id_aeronave" id="id_aeronave" required>
      <?php
      if ($aeronaves->num_rows > 0) {
          while ($a = $aeronaves->fetch_assoc()) {
              $selected = ($a['id'] == $manutencao['id_aeronave']) ? 'selected' : '';
              echo "<option value='{$a['id']}' $selected>" . htmlspecialchars($a['modelo']) . "</option>";
          }
      }
      ?>
    </select>

    <label for="data_manut">Data da Manutenção</label>
    <input type="date" id="data_manut" name="data_manut" value="<?= htmlspecialchars($manutencao['data_manut']) ?>" required>

    <label for="tipo_servico">Tipo de Serviço</label>
    <input type="text" id="tipo_servico" name="tipo_servico" value="<?= htmlspecialchars($manutencao['tipo_servico']) ?>" required>

    <label for="responsavel">Responsável</label>
    <input type="text" id="responsavel" name="responsavel" value="<?= htmlspecialchars($manutencao['responsavel']) ?>" required>

    <button type="submit">Salvar Alterações</button>

    <a href="listar_manutencoes.php" class="btn-voltar">Voltar para Lista</a>
  </form>

</body>
</html>
