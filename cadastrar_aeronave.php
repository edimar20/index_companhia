<?php
include 'conexao.php';

// Recebendo dados do formulário
$modelo = $_POST['modelo'];
$capacidade = $_POST['capacidade'];
$fabricante = $_POST['fabricante'];
$ano_fabricacao = $_POST['ano_fabricacao'];

// Inserindo no banco
$sql = "INSERT INTO aeronave (modelo, capacidade, fabricante, ano_fabricacao) 
        VALUES ('$modelo', $capacidade, '$fabricante', $ano_fabricacao)";

if ($conn->query($sql) === TRUE) {
    echo "Aeronave cadastrada com sucesso!<br><br>";
} else {
    echo "Erro ao cadastrar aeronave: " . $conn->error;
}

$conn->close();
?>

<a href="form_aeronave.php"><button>Cadastrar Outra Aeronave</button></a>
<br />
<br />

<a href="listar_aeronave.php"><button>Ver Lista de Aeronaves</button></a>
<br />

<a href="index.php"><button>Voltar ao Menu Principal</button></a>
