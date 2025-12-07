<?php
// CAMADA MODEL - Responsável pela conexão com o banco
$servidor = "sql100.infinityfree.com"; 
$usuario = "if0_40230678";    
$senha = "Hy3R7xFtCS65ydj";           
$banco_dados = "if0_40230678_rede"; 

// Criação da conexão
$conexao = mysqli_connect($servidor, $usuario, $senha, $banco_dados);

// Verifica se deu erro
if (mysqli_connect_errno()) {
    die("Falha na conexão: " . mysqli_connect_error());
}

// deu erro e pelo visto isso deve ajudar 
mysqli_set_charset($conexao, "utf8mb4");
?>