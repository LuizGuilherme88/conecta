<?php
$email = $_POST["Email"];
$Senha = $_POST["Senha"];
$tipo = $_POST["TipoUsuario"];

echo "$email - $Senha - $tipo";

if($tipo == "Cidadao"){
    require_once("conexao.php");

    $sql = "SELECT id_usuario,nome,email,senha FROM tb_usuarios WHERE email = :email;";

    $comando = $conn->prepare($sql);
    $comando->execute([
        ':email' => $email
    ]);

    $usuario = $comando -> fetch(PDO::FETCH_ASSOC);

    if($usuario && password_verify($Senha,$usuario['senha'])){
        session_start();
        $_SESSION['perfil'] = "Cidadao";
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nome'] = $usuario['nome'];
        header("Location:index.php");
    }
}

if($tipo == "Servidor"){
    require_once("conexao.php");

    $sql = "SELECT * FROM tb_servidores WHERE email = :email;";

    $comando = $conn->prepare($sql);
    $comando->execute([
        ':email' => $email
    ]);

    $servidor = $comando->fetch(PDO::FETCH_ASSOC);
   
    if($servidor && password_verify($Senha,$servidor['senha'])){
        session_start(); 
        echo "aqui";
        $_SESSION['perfil'] = "Servidor";
        $_SESSION['id_servidor'] = $servidor['id_servidor'];
        $_SESSION['nome'] = $servidor['nome'];
        $_SESSION['categoria'] = $servidor['categoria'];
        
        if($servidor['categoria'] == "Moderador"){
            header("Location:moderador.html.php");
        }
       
    }
}






?>