<?php 
include './backend/validacao.php';

//normalmente destino do formulário fica como inserir
$destino = "./backend/usuario/inserir.php";

//caso esteja alterando algum registro
//se for diferente de vazio, se tiver id na url
include './backend/conexao.php';
if(!empty($_GET['id'])){
  $id = $_GET['id'];
  $sql = "SELECT * FROM usuario WHERE id='$id' ";
  //executa sql
  $dados = mysqli_query($conexao, $sql);
  $usuarios = mysqli_fetch_assoc($dados);
  //destino agora será alterar
  $destino = "./backend/usuario/alterar.php";
}
include './backend/modulos/cabecalho.php';
?>

<body>

<?php include './backend/modulos/menu_superior.php'; ?>
 

<!-- configurando uma linha -->
<div class="row">
  <div class="col-2 menu"> 
   <?php include './backend/modulos/menu_lateral.php'; ?>
  </div>

  <div class="col-md m-3"> 

    <form action="<?= $destino ?>" method="post" >
      <div class="mb-3">
        <label class="form-label"> id </label>
        <input readonly name="id" value="<?php echo isset($usuarios) ? $usuarios['id'] : "" ?>" type="text" class="form-control">
      </div>
      <div class="mb-3">
        <label class="form-label"> Nome </label>
        <input name="nome" value="<?php echo isset($usuarios) ? $usuarios['nome'] : "" ?>" type="text" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label"> E-mail </label>
        <input name="email" value="<?php echo isset($usuarios) ? $usuarios['email'] : "" ?>" type="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label"> CPF </label>
        <input name="cpf" value="<?php echo isset($usuarios) ? $usuarios['cpf'] : "" ?>" type="text" class="form-control cpf" required>
      </div>
      <div class="mb-3">
        <label class="form-label"> Senha </label>
        <div class="input-group">
          <input name="senha" value="<?php echo isset($usuarios) ? $usuarios['senha'] : "" ?>" id="senha" type="password" class="form-control" required>
          <span class="input-group-text" onclick="visualizar()" style="cursor:pointer"> 
            <i id="olho" class="fa-solid fa-eye"></i> </span>
        </div>
      </div>

      <button type="submit" class="btn btn-primary"> Enviar </button>

    </form>

    
    
  </div>

  <div class="col-md m-3"> 
  <table class="table table-striped" id="tabela">
    <thead class="table-primary">
      <tr>
        <th> Nome </th>
        <th> CPF </th>
        <th> Senha </th>
        <th> Opções </th>
      </tr>
    </thead>
    <tbody>
      <?php
        include './backend/conexao.php';
       //busca todos usuários
        $sql = "SELECT * FROM usuario";
        //executa o comando
        $dados = mysqli_query($conexao, $sql);
        //percorrer todos os registros do banco
        while($coluna = mysqli_fetch_assoc($dados)){
      ?>
      <tr>
        <td> <?php echo $coluna['nome'] ?> </td>
        <td> <?php echo $coluna['cpf'] ?> </td>
        <td> <?php echo $coluna['senha'] ?> </td>
        <td> 
          <a href="./principal.php?id=<?= $coluna['id']?>"> <i class="fa-solid fa-pen-to-square" style="color: #0091ff;"></i> </a>
          <a href="<?php echo './backend/usuario/excluir.php?id='.$coluna['id'] ?>" onclick="return confirm('Deseja realmente excluir?')"> <i class="fa-solid fa-trash ms-2" style="color: #ff0000;"></i> </a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
    </table>
  </div>

</div>



   
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js" integrity="sha512-pHVGpX7F/27yZ0ISY+VVjyULApbDlD0/X0rgGbTqCE7WFW5MezNTWG/dnhtbBuICzsd0WQPgpE4REBLv+UqChw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
    <script src="http://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script src="http://threejs.org/examples/js/libs/stats.min.js"></script>
    <script src="./recursos/particle.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    <script src="./script.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/notyf/3.10.0/notyf.min.css" integrity="sha512-ZX18S8AwqoIm9QCd1EYun82IryFikdJt7lxj6583zx5Rvr5HoreO9tWY6f2VhSxvK+48vYFSf4zFtX/t2ge62g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/notyf/3.10.0/notyf.min.js" integrity="sha512-467grL09I/ffq86LVdwDzi86uaxuAhFZyjC99D6CC1vghMp1YAs+DqCgRvhEtZIKX+o9lR0F2bro6qniyeCMEQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
     <?php
        //se existir uma requisição get ERRO e se ERRO = 1
       
        if(isset($_SESSION['mensagem'])){
            echo "
                <script>
                var notyf= new Notyf({
                    duration:3000,
                    position: {
                        x: 'right',
                        y: 'top',
                    },
                });
                notyf.success(' ".$_SESSION['mensagem']." ');
                </script>
                ";
                unset($_SESSION['mensagem']);
        }
        ?>


<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9057404490431623"
     crossorigin="anonymous"></script>
<!-- codnote2 -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-9057404490431623"
     data-ad-slot="1058299941"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
</body>
</html>
