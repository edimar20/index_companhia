<?php
include 'conexao.php';

$id_aeronave = $_POST['id_aeronave'];
$data_manut = $_POST['data_manut'];
$tipo_servico = $_POST['tipo_servico'];
$responsavel = $_POST['responsavel'];

$sql = "INSERT INTO manutencao (id_aeronave, data_manut, tipo_servico, responsavel)
        VALUES ($id_aeronave, '$data_manut', '$tipo_servico', '$responsavel')";

if ($conn->query($sql) === TRUE) {
    echo "Manutenção cadastrada com sucesso!<br><br>";
} else {
    echo "Erro ao cadastrar manutenção: " . $conn->error;
}

$conn->close();
?>

<br><br>
<div style="margin-top: 20px;">
  <a href="form_manutencao.php"><button>Cadastrar Outra Manutenção</button></a>
  <br><br>
  <a href="listar_manutencoes.php"><button>Ver Lista de Manutenções</button></a>
  <br><br>
  <a href="index.php"><button>Voltar ao Menu Principal</button></a>
</div>
