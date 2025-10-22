<?php
include 'conexao.php';

// Recebendo dados do formulário
$id_passageiro = $_POST['id_passageiro'];
$id_voo = $_POST['id_voo'];
$assento = $_POST['assento'];
$status = $_POST['status'];

// Inserindo no banco
$sql = "INSERT INTO reserva (id_passageiro, id_voo, assento, status)
        VALUES ($id_passageiro, $id_voo, '$assento', '$status')";

if ($conn->query($sql) === TRUE) {
    echo "Reserva cadastrada com sucesso!<br><br>";
} else {
    echo "Erro ao cadastrar reserva: " . $conn->error;
}

$conn->close();
?>

<br><br>
<a href="form_reserva.php"><button>Cadastrar Outra Reserva</button></a>
<br><br>
<a href="listar_reservas.php"><button>Ver Lista de Reservas</button></a>
<br><br>
<a href="index.php"><button>Voltar ao Menu Principal</button></a>
