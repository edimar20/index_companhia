<?php
include 'conexao.php';

// Recebe dados do formulário
$nome = $_POST['nome'];
$breve = $_POST['brevê'];
$horas_voo = $_POST['horas_voo'];
$nacionalidade = $_POST['nacionalidade'];

// Insere no banco
$sql = "INSERT INTO piloto (nome, brevê, horas_voo, nacionalidade) VALUES ('$nome', '$breve', $horas_voo, '$nacionalidade')";

if ($conn->query($sql) === TRUE) {
    echo "Piloto cadastrado com sucesso!<br>";
    echo "<a href='form_piloto.php'>Cadastrar outro piloto</a><br>";
    echo "<a href='listar_piloto.php'>Ver lista de pilotos</a>";
} else {
    echo "Erro ao cadastrar piloto: " . $conn->error;
}

$conn->close();
?>
  <br><br>
<a href="index.php">
  <button>Voltar para a Lista</button>
</a>
