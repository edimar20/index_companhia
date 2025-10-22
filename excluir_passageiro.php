<?php
include 'conexao.php';

if (!isset($_GET['id'])) {
    echo "ID do passageiro não informado.";
    exit;
}

$id = $_GET['id'];

$sql = "DELETE FROM passageiro WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: listar_passageiros.php");
    exit;
} else {
    echo "Erro ao excluir passageiro: " . $conn->error;
}

$conn->close();
?>
