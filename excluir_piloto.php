<?php
include 'conexao.php';

if (!isset($_GET['id'])) {
    echo "ID do piloto não informado.";
    exit;
}

$id = $_GET['id'];

$sql = "DELETE FROM piloto WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: listar_pilotos.php");
    exit;
} else {
    echo "Erro ao excluir piloto: " . $conn->error;
}

$conn->close();
?>
