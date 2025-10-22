<?php
include 'conexao.php';

// Verifica se os dados foram enviados
if (!isset($_POST['id'], $_POST['nome'], $_POST['cpf'], $_POST['nacionalidade'], $_POST['telefone'])) {
    echo "Dados incompletos.";
    exit;
}

$id = $_POST['id'];
$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$nacionalidade = $_POST['nacionalidade'];
$telefone = $_POST['telefone'];

// Atualiza o passageiro
$sql = "UPDATE passageiro SET nome='$nome', cpf='$cpf', nacionalidade='$nacionalidade', telefone='$telefone' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: listar_passageiros.php");
    exit;
} else {
    echo "Erro ao atualizar passageiro: " . $conn->error;
}

$conn->close();
?>
