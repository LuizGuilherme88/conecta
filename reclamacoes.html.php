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
    <h2>Queremos ouvir você!</h2>
    <form action="reclamacoes.php" method="POST" enctype="multipart/form-data">
      <div>
        <label for="Categoria" class="form-label">Categoria</label>
        <select class="form-select" aria-label="Categoria" id="Categoria" name="Categoria">
        <option selected value="Limpeza pública">Limpeza pública</option>
        <option value="Água">Água</option>
        <option value="Iluminação pública">Iluminação pública</option>
        <option value="Saúde">Saúde</option>
        </select>
      </div>  

      <div class="mb-3">
        <label for="Assunto" class="form-label">Assunto</label>
        <input type="text" class="form-control" id="Assunto" aria-describedby="Assunto" name="Assunto">
               
      </div>

     <div class="mb-3">
       <label for="Descrição" class="form-label">Descrição</label>
        <textarea class="form-control" id="Descrição" rows="3" name="Descrição"></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label" for="Sugestão">Sugestão</label>
        <textarea name="Sugestão" id="Sugestão" class="form-control" rows="3"></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label" for="Bairro">Bairro</label>
        <input type="text" class="form-control" id="Bairro" aria-describedby="Bairro" name="Bairro">
      </div>

      <div class="mb-3">
        <label class="form-label" for="Rua">Rua</label>
        <input type="text" class="form-control" id="Rua" aria-describedby="Rua" name="Rua">
      </div>

      <div class="mb-3">
        <label class="form-label" for="Complemento">Complemento</label>
        <textarea id="Complemento" class="form-control" rows="3" name="Complemento"></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label" for="Foto">Foto</label>
        <input type="file" class="form-control" id="Foto" aria-describedby="Foto" name="Foto" accept="image/*">
      </div>

      <div class="form-check">
        <input type="radio" class="form-check-input" name="Tipo" id="Anônima" value="Anônima">
        <label for="Anônima" class="form-check-label">
          Reclamação Anônima
        </label>
      </div>
              
      <div class="form-chech">
        <input type="radio" class="form-check-input" name="Tipo" id="Indentificada" value="Indentificada">
        <label for="Indentificada" class="form-check-label">
          Reclamação Indentificada
        </label>

      </div>

      <div class="form-check">
        <input type="checkbox" class="form-check-input" id="Termos">
        <label for="Termos" class="form-check-label">
           Concordo com os Termos de Uso e a Política de Privacidade
        </label>

      </div>

      <div class="form-check mb-3">
        <input type="checkbox" class="form-check-input" id="Veracidade">
        <label for="Veracidade" class="form-check-label">
          Confirmo que todas as informações registradas são verídicas.
        </label>

      </div>
      <button type="submit" class="btn btn-primary">Enviar</button>
    </form>
  </div>

</div>

<?php require_once("rodape.php")?>
  
</body>
</html>
