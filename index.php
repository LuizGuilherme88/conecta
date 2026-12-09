<!DOCTYPE html>
<html lang="pt-br">
<head>
    <?php require_once("head.php")?>
</head>
<body class="d-flex flex-column min-vh-100">

<?php require_once("cabecalho.php")?>

<div class="container mt-3" >
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Sua voz faz a diferença</h5>
      <p class="card-text">Esse é um espaço onde você pode compartilhar suas reclamações e sugestões para melhorar a cidade.</p>
      
    </div>
  </div>



    <div class="row d-flex justify-content-around mt-3">
      <a href="reclamacoes.html.php" class="col-mds-4 col-sm-12 text-decoration-none" style="color: #0e0e0ed2">
        <div class="card mb-2" style="background-color: #ab040728;">
          <div class="card-body">
            <h5 class="card-title">Reclamação</h5>
            <p class="card-text">Envie sua reclamação aqui.</p>
          </div>
        </div>
      </a>
      
      <a href="reclamacoes.html.php" class="col-mds-4 col-sm-12 text-decoration-none" style="color: #181818">
        <div class="card mb-2" style="background-color: #e6eb9e;">
          <div class="card-body">
            <h5 class="card-title">Sugestão</h5>
            <p class="card-text">Envie sua sugestão aqui.</p>
          </div>
        </div>
      </a>

      <a href="reclamacoes.html.php" class="col-mds-4 col-sm-12 text-decoration-none" style="color: #030303d2">
        <div class="card mb-2" style="background-color: #8ff1a028;">
          <div class="card-body">
            <h5 class="card-title">Acompanhar Solicitações</h5>
            <p class="card-text">Acompanhar minhas solicitações.</p>
          </div>
        </div>
      </a>
      
      

    </div>
</div>

<?php require_once("rodape.php")?>


    
</body>
</html>