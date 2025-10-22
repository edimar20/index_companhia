<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Cadastrar Voo</title>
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
    input[type="datetime-local"] {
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
  <h1>Cadastro de Voo</h1>

  <form action="cadastrar_voo.php" method="post">
    <label>Código do Voo:</label>
    <input type="text" name="codigo" required />

    <label>Origem:</label>
    <input type="text" name="origem" required />

    <label>Destino:</label>
    <input type="text" name="destino" required />

    <label>Data de Saída:</label>
    <input type="datetime-local" name="data_saida" required />

    <input type="submit" value="Cadastrar Voo" />
  </form>

  <div class="nav-buttons">
    <a href="listar_voos.php"><button type="button">Ver Lista de Voos</button></a>
    <a href="index.php"><button type="button">Voltar ao Menu</button></a>
  </div>
</body>
</html>
