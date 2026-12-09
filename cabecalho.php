<?php
if (session_status() === PHP_SESSION_NONE){
  session_start();
}

//session_destroy();

?>


<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">
      <img src="img/Gemini_Generated_Image_chwbknchwbknchwb-removebg-preview.png" alt="" width="100">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Início</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Reclamações</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Sugestões
          </a>
          
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Acompanhar solicitações</a>
        </li>
         
         
        
        
      </ul>
      <ul class="navbar-nav ms-auto px-3">
        <li class="nav-item mx-1">
          <a href="" class="nav-link">A+</a>
        </li>
        <li class="nav-item mx-1">
          <a href="" class="nav-link">A-</a>

        </li>
    
        <li class="nav-item mx-1">
          <a href="#" class="navbar-brand">
            <img src="img/contraste-removebg-preview.png" alt="" height="32">
          </a>


        </li>
        <?php  if(isset($_SESSION['id_usuario']) && $_SESSION['perfil'] == 'Cidadao'){?>
        <li class="nav-item dropdown">
          <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button" data-bs-toggle="dropdown"><i class="fa-solid fa-circle-user"></i>
          <?php echo $_SESSION['nome'];?>
        
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li>
            <a href="#" class="dropdown-item">Perfil</a>
          </li>
          <li>
            <a href="#" class="dropdown-item">Sair</a>
          </li>

        </ul>

        </li>
        <?php } else { ?>
        <a href="login.html.php" class="btn btn-entrar px-4 py-1 ms-1">Entrar</a>
        <?php }?>

    </div>
  </div>
</nav>