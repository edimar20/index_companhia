<?php
include 'conexao.php';

// Receber dados
$id_passageiro = $_POST['id_passageiro'];
$peso = $_POST['peso'];
$tipo = $_POST['tipo'];
$codigo_etiqueta = $_POST['codigo_etiqueta'];

// Inserir no banco
$sql = "INSERT INTO bagagem (id_passageiro, peso, tipo, codigo_etiqueta) 
        VALUES ($id_passageiro, $peso, '$tipo', '$codigo_etiqueta')";

if ($conn->query($sql) === TRUE) {
    echo "Bagagem cadastrada com sucesso!<br><br>";
} else {
    echo "Erro ao cadastrar bagagem: " . $conn->error;
}

$conn->close();
?>

<a href="form_bagagem.php"><button>Cadastrar Outra Bagagem</button></a>
<br><br>
<a href="listar_bagagens.php"><button>Ver Lista de Bagagens</button></a>
<br><br>
<a href="index.html"><button>Voltar ao Menu Principal</button></a>
