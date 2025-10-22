<?php
include 'conexao.php';

if (!isset($_GET['id'])) {
    echo "ID da reserva não especificado.";
    exit;
}

$id = intval($_GET['id']);

// Buscar dados da reserva para preencher o formulário
$sql = "SELECT r.id, r.assento, r.status, r.id_passageiro, r.id_voo, p.nome AS passageiro_nome, v.id AS voo_id
        FROM reserva r
        JOIN passageiro p ON r.id_passageiro = p.id
        JOIN voo v ON r.id_voo = v.id
        WHERE r.id = $id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo "Reserva não encontrada.";
    exit;
}

$reserva = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recebe dados do formulário
    $assento = $conn->real_escape_string($_POST['assento']);
    $status = $conn->real_escape_string($_POST['status']);

    // Atualizar no banco
    $update_sql = "UPDATE reserva SET assento='$assento', status='$status' WHERE id=$id";
    if ($conn->query($update_sql) === TRUE) {
        header('Location: listar_reservas.php');
        exit;
    } else {
        $erro = "Erro ao atualizar reserva: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Editar Reserva</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f2f2f2;
      padding: 20px;
    }
    form {
      max-width: 400px;
      margin: auto;
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    label {
      display: block;
      margin-top: 10px;
      font-weight: 600;
    }
    input[type=text], select {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    button {
      margin-top: 15px;
      padding: 10px;
      background-color: #2980b9;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 700;
    }
    button:hover {
      background-color: #3498db;
    }
    .error {
      color: red;
      margin-top: 10px;
    }
  </style>
</head>
<body>

<h2>Editar Reserva #<?php echo $reserva['id']; ?></h2>

<form method="post">
  <label>Passageiro:</label>
  <input type="text" value="<?php echo htmlspecialchars($reserva['passageiro_nome']); ?>" disabled>

  <label>Voo:</label>
  <input type="text" value="Voo <?php echo htmlspecialchars($reserva['voo_id']); ?>" disabled>

  <label for="assento">Assento:</label>
  <input type="text" name="assento" id="assento" value="<?php echo htmlspecialchars($reserva['assento']); ?>" required>

  <label for="status">Status:</label>
  <select name="status" id="status" required>
    <option value="Confirmada" <?php if ($reserva['status'] == 'Confirmada') echo 'selected'; ?>>Confirmada</option>
    <option value="Pendente" <?php if ($reserva['status'] == 'Pendente') echo 'selected'; ?>>Pendente</option>
    <option value="Cancelada" <?php if ($reserva['status'] == 'Cancelada') echo 'selected'; ?>>Cancelada</option>
  </select>

  <button type="submit">Salvar Alterações</button>
</form>

<?php if (isset($erro)) echo "<p class='error'>$erro</p>"; ?>

<p><a href="listar_reservas.php">Voltar para a lista de reservas</a></p>

</body>
</html>
