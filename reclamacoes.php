<?php
$Categoria = $_POST["Categoria"];
$Assunto = $_POST ["Assunto"];
$Descricao = $_POST["Descrição"];
$Sugestao = $_POST["Sugestão"];
$Bairro = $_POST["Bairro"];
$Rua = $_POST["Rua"];
$Complemento = $_POST["Complemento"];
$Foto = $_FILES["Foto"];
$Tipo = $_POST["Tipo"]; //referente se é anônima ou n
//echo "Categoria: $Categoria <br> Assunto: $Assunto <br> Tipo: $Tipo";
//armazenar a foto na pasta fotos e encaminhar o caminho no banco de dados
//nome original da imagem
$nomeOriginal = $Foto['name'];
//caminho temporario do arquivo
$caminhoTemporario = $Foto['tmp_name'];
//gera um nome unico pra imagem
//INDENTIFICAR A EXTENSÃO DO ARQUIVO 
$Extensao = pathinfo($nomeOriginal, PATHINFO_EXTENSION);
$nomeFoto = uniqid() . "." . $Extensao;

//caminho da pasta onde ficara
$pasta = "fotos/";
//caminho completo da foto
$caminhoFoto = $pasta . $nomeFoto;

//mover a foto para a pasta 
move_uploaded_file($caminhoTemporario, $caminhoFoto);

//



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

$sql = "INSERT INTO tb_reclamacoesa (protocolo,senha,categoria,assunto,descricao, sugestao, bairro, rua, complemento,foto,dataFinal,status) VALUES (:protocolo, :senha, :categoria,:assunto,:descricao,:sugestao,:bairro,:rua,:complemento,:foto,:dataFinal,:status);";

$comando = $conn->prepare($sql);

//COMANDO SQL PARA PEGAR O MAIOR PROTOCOLO NA TABELA
$sql = "SELECT MAX(protocolo) AS maior_protocolo FROM tb_reclamacoesa";
//PREPARA A PESQUISA COM A CONEXÃO E O COMANDO SQL
$pesquisa = $conn->prepare($sql);
//EXECUTA A PESQUISA
$pesquisa->execute();
//TREANSFORMA O RESULTADO DA PESQUISA EM UM ARRAY ASSOCIATIVO
$resposta = $pesquisa->fetch(PDO::FETCH_ASSOC);
//insere o valor do maior protocolo na variavel
$maiorProtocolo = $resposta['maior_protocolo'];
//incrementa o valor na variavel
$maiorProtocolo++;

//GERANDO SENHA ALEATORIO DE TAMANO OITO
$caracteres = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";
$senha = '';

for($i=0;$i<8;$i++){
    $senha = $senha . $caracteres[random_int(0,strlen($caracteres) - 1)];
}

$comando -> execute([
    ':protocolo' => $maiorProtocolo,
    ':senha' => $senha,
    ':categoria' => $Categoria,
    ':assunto' => $Assunto,
    ':descricao' => $Descricao,
    ':sugestao' => $Sugestao,
    ':bairro' => $Bairro,
    ':rua' => $Rua,
    ':complemento' => $Complemento,
    ':foto' => $caminhoFoto,
    ':dataFinal' => NULL,
    'status' => 'Iniciada'
]);
echo "Reclamação realizada com sucesso!";

?>