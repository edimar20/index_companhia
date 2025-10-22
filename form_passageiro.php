<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Cadastrar Passageiro</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f2f2f2;
      margin: 0;
      padding: 20px;
    }

    h1 {
      text-align: center;
      color: #2c3e50;
      font-size: 2.5rem;
      margin-bottom: 30px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
      letter-spacing: 1px;
    }

    form {
      max-width: 400px;
      margin: 0 auto;
      background: #fff;
      padding: 25px 30px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    label {
      font-weight: 600;
      color: #34495e;
    }

    input[type="text"],
    input[type="submit"] {
      padding: 12px 15px;
      font-size: 1rem;
      border: 1px solid #ccc;
      border-radius: 6px;
      outline: none;
      transition: border-color 0.3s ease;
      width: 100%;
      box-sizing: border-box;
    }

    input[type="text"]:focus {
      border-color: #2980b9;
    }

    input[type="submit"] {
      background-color: #2980b9;
      color: white;
      font-weight: 700;
      border: none;
      cursor: pointer;
      transition: background-color 0.3s ease;
      margin-top: 10px;
    }

    input[type="submit"]:hover {
      background-color: #3498db;
    }

    /* Estilo para os botões de navegação */
    .form-buttons {
      max-width: 400px;
      margin: 20px auto 0 auto;
      display: flex;
      justify-content: center;
      gap: 15px;
    }

    .form-buttons a {
      text-decoration: none;
      background-color: #2980b9;
      color: white;
      padding: 12px 20px;
      border-radius: 6px;
      font-weight: 700;
      font-size: 1rem;
      display: inline-block;
      text-align: center;
      transition: background-color 0.3s ease;
      cursor: pointer;
    }

    .form-buttons a:hover {
      background-color: #3498db;
    }
  </style>
</head>
<body>
  <h1>Cadastro de Passageiro</h1>

  <form action="cadastrar_passageiro.php" method="post">
    <label>Nome:</label>
    <input type="text" name="nome" required />

    <label>CPF:</label>
    <input type="text" name="cpf" required />

    <label>Nacionalidade:</label>
    <input type="text" name="nacionalidade" required />

    <label>Telefone:</label>
    <input type="text" name="telefone" required />

    <input type="submit" value="Cadastrar" />
  </form>

  <!-- Botões de navegação -->
  <div class="form-buttons">
    <a href="listar_passageiros.php">Ver Lista de Passageiros</a>
    <a href="index.php">Voltar ao Menu</a>
  </div>
</body>
</html>
