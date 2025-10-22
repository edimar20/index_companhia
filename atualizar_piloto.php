<?php
include 'conexao.php';

if (!isset($_POST['id'], $_POST['nome'], $_POST['breve'], $_POST['horas_voo'], $_POST['nacionalidade'])) {
    echo "Dados incompletos.";
    exit;
}

$id = $_POST['id'];
$nome = $_POST['nome'];
$breve = $_POST['breve'];
$horas_voo = $_POST['horas_voo'];
$nacionalidade = $_POST['nacionalidade'];

$sql = "UPDATE piloto SET nome='$nome', brevê='$breve', horas_voo=$horas_voo, nacionalidade='$nacionalidade' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: listar_pilotos.php");
    exit;
} else {
    echo "Erro ao atualizar piloto: " . $conn->error;
}

$conn->close();
?>
