<?php
include 'conexao.php';

if (!isset($_GET['id'])) {
    echo "ID do passageiro não informado.";
    exit;
}

$id = $_GET['id'];

$sql = "SELECT * FROM passageiro WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows != 1) {
    echo "Passageiro não encontrado.";
    exit;
}

$passageiro = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Passageiro</title>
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

        input[type="text"] {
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

    <h1>Editar Passageiro</h1>

    <div class="form-container">
        <form action="atualizar_passageiro.php" method="post">
            <input type="hidden" name="id" value="<?php echo $passageiro['id']; ?>">

            <label>Nome:</label>
            <input type="text" name="nome" value="<?php echo htmlspecialchars($passageiro['nome']); ?>" required>

            <label>CPF:</label>
            <input type="text" name="cpf" value="<?php echo htmlspecialchars($passageiro['cpf']); ?>" required>

            <label>Nacionalidade:</label>
            <input type="text" name="nacionalidade" value="<?php echo htmlspecialchars($passageiro['nacionalidade']); ?>" required>

            <label>Telefone:</label>
            <input type="text" name="telefone" value="<?php echo htmlspecialchars($passageiro['telefone']); ?>" required>

            <input type="submit" value="Atualizar">
            <a href="listar_passageiros.php" class="btn-secondary">Cancelar</a>
        </form>
    </div>

</body>
</html>
