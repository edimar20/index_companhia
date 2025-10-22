<?php
include 'conexao.php';

if (!isset($_GET['id'])) {
    header('Location: listar_manutencoes.php');
    exit;
}

$id = intval($_GET['id']);

$sql = "DELETE FROM manutencao WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    header('Location: listar_manutencoes.php');
} else {
    echo "Erro ao excluir manutenção: " . $conn->error;
}
$conn->close();
?>
