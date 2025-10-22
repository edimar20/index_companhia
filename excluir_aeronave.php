<?php
include 'conexao.php';

if (!isset($_GET['id'])) {
    die("ID da aeronave não informado.");
}

$id = intval($_GET['id']);

$sql = "DELETE FROM aeronave WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    echo "Aeronave excluída com sucesso!<br>";
    echo "<a href='listar_aeronaves.php'>Voltar para lista de aeronaves</a>";
} else {
    echo "Erro ao excluir aeronave: " . $conn->error;
}

$conn->close();
?>
