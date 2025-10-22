<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <title>Cadastrar Piloto</title>
</head>
<body>
  <h1>Cadastro de Piloto</h1>
  <form action="cadastrar_piloto.php" method="post">
    <label>Nome:</label><br />
    <input type="text" name="nome" required /><br /><br />

    <label>Brevê:</label><br />
    <input type="text" name="breve" required /><br /><br />

    <label>Horas de Voo:</label><br />
    <input type="number" name="horas_voo" min="0" required /><br /><br />

    <label>Nacionalidade:</label><br />
    <input type="text" name="nacionalidade" required /><br /><br />

    <input type="submit" value="Cadastrar" />
  </form>

  <p><a href="listar_pilotos.php">Ver lista de pilotos</a></p>
</body>
</html>
