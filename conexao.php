<?php
$servidor = "localhost";
$usuario = "root";        // ou outro usuário do seu MySQL
$senha = "";              // coloque a senha do seu MySQL, se tiver
$banco = "companhia_aerea";

// Criar conexão
$conn = new mysqli($servidor, $usuario, $senha, $banco);

// Checar conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
} else {
    // echo "Conectado com sucesso!";
}
?>
