<?php
$nome = "Yasmin";
$email = "yasmin123@gmail.com";
$Senha = "123";
$categoria = "Moderador";

$senhaHash = password_hash($Senha, PASSWORD_DEFAULT);

require_once("conexao.php");

$sql = "INSERT INTO tb_servidores (nome,email,senha,categoria,status) VALUES (:nome,:email,:senha,:categoria,:status);";
$comando = $conn->prepare($sql);
$comando -> execute([
    ':nome' => $nome,
    ':email' => $email,
    ':senha' => $senhaHash,
    ':categoria' => $categoria,
    ':status' => "Ativo"
]);



?>