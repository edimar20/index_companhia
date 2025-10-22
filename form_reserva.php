<?php
include 'conexao.php';

// Buscar passageiros
$passageiros = $conn->query("SELECT id, nome FROM passageiro");

// Buscar voos
$voos = $conn->query("SELECT id FROM voo");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Cadastrar Reserva</title>
  <link rel="stylesheet" href="inicio.css" />
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f2f2f2;
      margin: 0;
      padding: 20px;
    }

    h1 {
      color: #2c3e50;
      text-align: center;
      margin-bottom: 30px;
    }

    form {
      max-width: 400px;
      margin: 0 auto;
      background: white;
      padding: 25px 30px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    label {
      font-weight: 600;
      display: block;
      margin-bottom: 6px;
      color: #34495e;
    }

    input[type="text"],
    select {
      width: 100%;
      padding: 8px 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
    }

    input[type="submit"] {
      background-color: #2980b9;
      color: white;
      border: none;
      padding: 12px 25px;
      border-radius: 6px;
      font-size: 1.1rem;
      font-weight: 700;
      cursor: pointer;
      transition: background-color 0.3s ease;
      display: block;
      width: 100%;
      margin-top: 10px;
    }

    input[type="submit"]:hover {
      background-color: #3498db;
    }

    /* Estilo para os botões de navegação */
    .nav-buttons {
      max-width: 400px;
      margin: 30px auto 0 auto;
      display: flex;
      justify-content: space-between;
      gap: 10px;
    }

    .nav-buttons a {
      flex: 1;
      text-align: center;
      text-decoration: none;
    }

    .nav-buttons a button {
      width: 100%;
      background-color: #2980b9;
      color: white;
      border: none;
      padding: 12px 0;
      border-radius: 6px;
      font-size: 1.1rem;
      font-weight: 700;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .nav-buttons a button:hover {
      background-color: #3498db;
    }
  </style>
</head>
<body>
  <h1>Cadastro de Reserva</h1>
  <form action="cadastrar_reserva.php" method="post">
    <label>Passageiro:</label>
    <select name="id_passageiro" required>
      <option value="">-- Selecione --</option>
      <?php while ($p = $passageiros->fetch_assoc()) : ?>
        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nome']) ?> (ID: <?= $p['id'] ?>)</option>
      <?php endwhile; ?>
    </select>

    <label>Voo:</label>
    <select name="id_voo" required>
      <option value="">-- Selecione --</option>
      <?php while ($v = $voos->fetch_assoc()) : ?>
        <option value="<?= $v['id'] ?>">Voo #<?= $v['id'] ?></option>
      <?php endwhile; ?>
    </select>

    <label>Assento:</label>
    <input type="text" name="assento" required />

    <label>Status:</label>
    <input type="text" name="status" required />

    <input type="submit" value="Cadastrar" />
  </form>

  <div class="nav-buttons">
    <a href="listar_reservas.php"><button type="button">Ver Lista de Reservas</button></a>
    <a href="index.php"><button type="button">Voltar ao Menu</button></a>
  </div>
</body>
</html>
