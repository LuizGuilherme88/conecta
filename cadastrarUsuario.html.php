<!DOCTYPE html>
<html lang="pt-br">
<head>
  <!--links das bibliotecas e frameworks-->
    <?php require_once("head.php")?>
</head>
<body class="d-flex flex-column min-vh-100">
  <!--menu de navegação do site-->
<?php require_once("cabecalho.php")?>


<div class="container p-4">
  <div class="card p-3">
    <h2>Cadastre-se aqui!</h2>
    <form action="Cadastrarusuario.php" method="POST">
        
      <div class="mb-3">
        <label for="nome" class="form-label">Nome</label>
        <input type="text" class="form-control" id="nome" aria-describedby="nome" name="nome" required>
               
      </div>

      <div class="mb-3">
        <label for="cpf" class="form-label">CPF</label>
        <input type="text" class="form-control" id="cpf" aria-describedby="cpf" name="cpf" required>
               
      </div>

      <div class="mb-3">
        <label for="Email" class="form-label">Email</label>
        <input type="email" class="form-control" id="Email" aria-describedby="Email" name="Email" required>
               
      </div>

      <div class="mb-3">
        <label class="form-label" for="Senha">Senha</label>
        <input type="password" class="form-control" id="Senha" aria-describedby="Senha" name="Senha" required>
      </div>

       <div class="mb-3">
        <label class="form-label" for="ConfirmarSenha">Confirmar Senha</label>
        <input type="password" class="form-control" id="ConfirmarSenha" aria-describedby="ConfirmarSenha" name="ConfirmarSenha" required>
      </div>

      <div class="form-check mb-3">
         <input type="checkbox" class="form-check-input" id="notificacoes" name="notificacoes">
         <label for="Veracidade" class="form-check-label">
           Concordo em receber notificações por e-mail.
         </label>
       </div> 
  
      <button type="submit" class="btn btn-primary">Enviar</button>
    </form>
  </div>

</div>

<?php require_once("rodape.php")?>
  
</body>
</html>
