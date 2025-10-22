<?php
include 'conexao.php';

if (!isset($_GET['id'])) {
    echo "ID da reserva não especificado.";
    exit;
}

$id = intval($_GET['id']);

// Deletar reserva
$sql = "DELETE FROM reserva WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    header('Location: listar_reservas.php');
    exit;
} else {
    echo "Erro ao excluir reserva: " . $conn->error;
}

$conn->close();
?>
