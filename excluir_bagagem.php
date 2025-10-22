<?php
include 'conexao.php';

if (!isset($_GET['id'])) {
    echo "ID da bagagem não especificado.";
    exit;
}

$id = intval($_GET['id']);

$sql = "DELETE FROM bagagem WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "Bagagem excluída com sucesso!<br>";
    echo "<a href='listar_bagagens.php'>Voltar para a lista</a>";
} else {
    echo "Erro ao excluir bagagem: " . $conn->error;
}
?>
