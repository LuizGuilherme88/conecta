<?php
//CONEXÃO COM BANCO DE DADOS
$host = "localhost";
$banco = "bd_falaconecta";
$usuario = "root";
$senha = "";
$charset = "utf8mb4";

try{
    $conn = new PDO(
     "mysql:host=$host;dbname=$banco;charset=utf8mb4",$usuario,$senha
    );
    echo "Conectado";
    $conn -> setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
  
}catch(PDOException $e){
    die("Erro na conexão: ". $e->getMessage());
}


?>