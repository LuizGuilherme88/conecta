<!DOCTYPE html>
<html lang="pt-br">
<head>
  <!--links das bibliotecas e frameworks-->
    <?php require_once("head.php")?>
</head>
<body class="d-flex flex-column min-vh-100">
  <!--menu de navegação do site-->
  <?php require_once("cabecalho.php")?>

  <?php 
    //conexão com banco de dados
    require_once("conexao.php");
    //pesquisa as reclamações
    $sql = "SELECT * FROM tb_reclamacoesa;";

    $comando = $conn->prepare($sql);
    $comando->execute();
    $reclamacoes = $comando->fetchAll(PDO::FETCH_ASSOC);

  ?>


  <div class="container">
    <div class="row d-flex justify-content-around">
      <div class="card p-3 mt-3">
        <div class="card-body">
          <h3 class="card-title text-success mb-3">Solicitações</h3>
          <table class="table">
            <thead>
              <tr>
              <th scope="col">ID</th>
              <th scope="col">Categoria</th>
              <th scope="col">Assunto</th>
              <th scope="col">Status</th>
              <th scope="col">Acompanhar</th>
              </tr>

            </thead>
            <tbody>
              <?php  foreach ($reclamacoes as $r):?>
                <tr>
                  <th scope="row"><?=$r['id_reclamacao']?></th>
                  <td scope="row"><?=$r['categoria']?></td>
                  <td><?=$r['assunto']?></td>
                  <td><?=$r['status']?></td>
                  <td>
                    <button class="btn btn-success" type="button" onclick="acompanhar(this)" data-id="<?=$r['id_reclamacao']?>" data-categoria="<?=$r['categoria']?>" data-protocolo="<?=$r['protocolo']?>" data-assunto="<?=$r['assunto']?>" data-dercicao="<?=$r['descricao']?>" data-sugestao="<?=$r['sugestao']?>" data-bairro="<?=$r['bairro']?>" data-rua="<?=$r['rua']?>" data-complemento="<?=$r['complemento']?>" data-foto="<?=$r['foto']?>" data-inicio="<?=$r['dataInicial']?>" data-fim="<?=$r['dataFinal']?>" data-status="<?=$r['status']?>">
                      
                     <i class="fas fa-search"></i>

                    </button>
                  </td>
                </tr>
                <?php endforeach;?>

                <?php if (empty($reclamacoes)): ?>

                  <tr>
                    <td colspan="6" class="text-center">
                      Nenhuma Solicitação
                    </td>
                  </tr>
                <?php endif; ?>  
              

            </tbody>
          </table>

        </div>

      </div>

    </div>
      
    
  </div>

  <?php require_once("rodape.php")?>
  
</body>

<!--MODAL DE EXIBIÇÃO DAS RECLAMAÇÕES-->
<div class="modal" tabindex="-1" id="modalAcompanhar">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Acompanhamento de Reclamações</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
      <form action="reclamacoes.php" method="POST" enctype="multipart/form-data">

      <div class="mb-3">
        <label for="Data" class="form-label">Data Inicial</label>
        <input type="date" class="form-control" id="Data" aria-describedby="Data" name="Data" readonly>
               
      </div>



      <div class="mb-3">
        <label for="Protocolo" class="form-label">Protocolo</label>
        <input type="text" class="form-control" id="Protocolo" aria-describedby="Protocolo" name="Protocolo" readonly>
               
      </div>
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
        <input type="text" class="form-control" id="Assunto" aria-describedby="Assunto" name="Assunto" readonly>
               
      </div>

     <div class="mb-3">
       <label for="Descrição" class="form-label">Descrição</label>
        <textarea class="form-control" id="Descrição" rows="3" name="Descrição" readonly></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label" for="Sugestão">Sugestão</label>
        <textarea name="Sugestão" id="Sugestão" class="form-control" rows="3" readonly></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label" for="Bairro">Bairro</label>
        <input type="text" class="form-control" id="Bairro" aria-describedby="Bairro" name="Bairro" readonly>
      </div>

      <div class="mb-3">
        <label class="form-label" for="Rua">Rua</label>
        <input type="text" class="form-control" id="Rua" aria-describedby="Rua" name="Rua" readonly>
      </div>

      <div class="mb-3">
        <label class="form-label" for="Complemento">Complemento</label>
        <textarea id="Complemento" class="form-control" rows="3" name="Complemento" readonly></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label" for="Foto">Foto</label>
        <div id="fotoContainer"></div>
      </div>

       <div class="mb-3">
        <label class="form-label" for="Resposta">Mensagem de resposta</label>
        <textarea name="Resposta" id="Resposta" class="form-control" rows="3"></textarea>
      </div>

      <div class="form-chech">
        <input type="radio" class="form-check-input" name="Status" id="Encaminhada" value="Encaminhada">
        <label for="Encaminhada" class="form-check-label">
          Encaminhada para o setor responsável
        </label>

      </div>

      <div class="form-chech">
        <input type="radio" class="form-check-input" name="Status" id="Cancelada" value="Cancelada">
        <label for="Cancelada" class="form-check-label">
          Cancelada
        </label>

      </div>

      <button type="submit" class="btn btn-primary">Enviar</button>
    </form>
    </div>
    
  </div>
</div>


<script>
  function acompanhar(botao){
    const dados = botao.dataset;
    document.getElementById("Categoria").value    = dados.categoria;
    document.getElementById("Assunto").value      = dados.assunto;
    document.getElementById("Descrição").value    = dados.descricao;
    document.getElementById("Sugestão").value     = dados.sugestao;
    document.getElementById("Bairro").value       = dados.bairro;
    document.getElementById("Rua").value          = dados.rua;
    document.getElementById("Complemento").value  = dados.complemento;
    document.getElementById("Protocolo").value    = dados.protocolo;
    document.getElementById("Data").value         = dados.inicio.substring(0,10);
    

    //abre o modal
    const elemento = document.getElementById("modalAcompanhar");
    const modal = bootstrap.Modal.getOrCreateInstance(elemento);
    modal.show();
    
    const fotoContainer = document.getElementById("fotoContainer");

    if (dados.foto){
      fotoContainer.innerHTML = `<img src="./${dados.foto}" class="img-fluid rounded" style="max-height: 250px;">`
    
    } else{
      fotoContainer.innerHTML = "Nenhuma foto disponivel";
    }
  }

</script>

</html>