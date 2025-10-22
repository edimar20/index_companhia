<?php
include 'conexao.php';

if (
    !isset($_POST['id']) ||
    !isset($_POST['modelo']) ||
    !isset($_POST['capacidade']) ||
    !isset($_POST['fabricante']) ||
    !isset($_POST['ano_fabricacao'])
) {
    die("Dados incompletos.");
}

$id = intval($_POST['id']);
$modelo = $conn->real_escape_string($_POST['modelo']);
$capacidade = intval($_POST['capacidade']);
$fabricante = $conn->real_escape_string($_POST['fabricante']);
$ano_fabricacao = intval($_POST['ano_fabricacao']);

$sql = "UPDATE aeronave SET 
          modelo = '$modelo',
          capacidade = $capacidade,
          fabricante = '$fabricante',
          ano_fabricacao = $ano_fabricacao
        WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    echo "Aeronave atualizada com sucesso!<br>";
    echo "<a href='listar_aeronaves.php'>Voltar para lista de aeronaves</a>";
} else {
    echo "Erro ao atualizar aeronave: " . $conn->error;
}

$conn->close();
?>
