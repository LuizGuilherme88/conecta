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
    <h2>Login</h2>
    <form action="login.php" method="POST">
      
      <div class="mb-3">
        <label for="Email" class="form-label">Email</label>
        <input type="email" class="form-control" id="Email" aria-describedby="Email" name="Email" required>
               
      </div>

      <div class="mb-3">
        <label class="form-label" for="Bairro">Senha</label>
        <input type="password" class="form-control" id="Senha" aria-describedby="Senha" name="Senha" required>
      </div>

      <div>
        <label for="TipoUsuario" class="form-label">Tipo de usuário</label>
        <select class="form-select" aria-label="TipoUsuario" id="TipoUsuario" name="TipoUsuario">
        <option value="Cidadao">Cidadao</option>
        <option value="Servidor">Servidor</option>
        </select>
      </div>  

      <div class="text-center">
        <a href="#">Esqueci minha senha</a>

      </div>
      
      <div class="text-center">
        <a href="cadastrarUsuario.html.php">Cadastre-se</a>

      </div>
  
      <button type="submit" class="btn btn-primary">Entrar</button>
    </form>
  </div>

</div>

<?php require_once("rodape.php")?>
  
</body>
</html>
