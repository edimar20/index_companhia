<?php
include 'conexao.php';

if (!isset($_GET['id'])) {
    echo "ID do piloto não informado.";
    exit;
}

$id = $_GET['id'];

$sql = "SELECT * FROM piloto WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows != 1) {
    echo "Piloto não encontrado.";
    exit;
}

$piloto = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <title>Editar Piloto</title>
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

        .form-container {
            max-width: 600px;
            margin: 0 auto 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
        }

        input[type="submit"],
        .btn-secondary {
            background-color: #2980b9;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            display: inline-block;
            transition: background-color 0.3s ease;
            margin-right: 10px;
        }

        input[type="submit"]:hover,
        .btn-secondary:hover {
            background-color: #3498db;
        }

        .btn-secondary {
            text-decoration: none;
        }
    </style>
</head>
<body>

    <h1>Editar Piloto</h1>

    <div class="form-container">
        <form action="atualizar_piloto.php" method="post">
            <input type="hidden" name="id" value="<?php echo $piloto['id']; ?>">

            <label>Nome:</label>
            <input type="text" name="nome" value="<?php echo htmlspecialchars($piloto['nome']); ?>" required>

            <label>Brevê:</label>
            <input type="text" name="breve" value="<?php echo htmlspecialchars($piloto['brevê']); ?>" required>

            <label>Horas de Voo:</label>
            <input type="number" name="horas_voo" value="<?php echo $piloto['horas_voo']; ?>" required>

            <label>Nacionalidade:</label>
            <input type="text" name="nacionalidade" value="<?php echo htmlspecialchars($piloto['nacionalidade']); ?>" required>

            <input type="submit" value="Atualizar">
            <a href="listar_pilotos.php" class="btn-secondary">Cancelar</a>
        </form>
    </div>

</body>
</html>
