<?php
include 'conexao.php';

// Recebe dados
$codigo = $_POST['codigo'];
$origem = $_POST['origem'];
$destino = $_POST['destino'];
$data_saida = $_POST['data_saida'];

// Inserção
$sql = "INSERT INTO voo (codigo, origem, destino, data_saida)
        VALUES ('$codigo', '$origem', '$destino', '$data_saida')";

if ($conn->query($sql) === TRUE) {
    echo "Voo cadastrado com sucesso!<br><br>";
} else {
    echo "Erro ao cadastrar voo: " . $conn->error;
}

$conn->close();
?>

<br><br>
<div style="margin-top: 20px;">
  <a href="form_voo.php"><button>Cadastrar Outro Voo</button></a>
  <br><br>
  <a href="listar_voos.php"><button>Ver Lista de Voos</button></a>
  <br><br>
  <a href="index.php"><button>Voltar ao Menu Principal</button></a>
</div>
