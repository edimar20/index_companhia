<?php
include 'conexao.php';

if (!isset($_GET['id'])) {
    header('Location: listar_voos.php');
    exit;
}

$id = intval($_GET['id']);

$sql = "DELETE FROM voo WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    header('Location: listar_voos.php');
    exit;
} else {
    echo "Erro ao excluir voo: " . $conn->error;
}

$conn->close();
?>
