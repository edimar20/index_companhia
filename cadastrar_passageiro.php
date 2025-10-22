<?php
include 'conexao.php';

// Pegando dados do formulário via POST
$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$nacionalidade = $_POST['nacionalidade'];
$telefone = $_POST['telefone'];

// Montar o SQL para inserir dados na tabela passageiro
$sql = "INSERT INTO passageiro (nome, cpf, nacionalidade, telefone) VALUES ('$nome', '$cpf', '$nacionalidade', '$telefone')";

if ($conn->query($sql) === TRUE) {
    echo "Passageiro cadastrado com sucesso!<br>";
    echo "<a href='form_passageiro.php'>Cadastrar outro passageiro</a><br>";
    echo "<a href='listar_passageiros.php'>Ver lista de passageiros</a>";
} else {
    echo "Erro ao cadastrar passageiro: " . $conn->error;
}

$conn->close();
?>

<br><br>
<a href="index.php">
  <button>Voltar para a Lista</button>
</a>
