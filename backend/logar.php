<?php
    include 'conexao.php';
    
    //receber o cpf e senha do fronend(name) por requisição
    $cpf = $_REQUEST['cpf'];
    $senha = $_REQUEST['senha'];  

    echo "<h2> Seu cpf é $cpf e senha é $senha </h2>";

    //SQL que busca no banco um usuário com cpf e senha específica
    $sql = "SELECT * FROM usuario WHERE cpf='$cpf' AND senha='$senha' ";
    //executar o SQL
    $resultado = mysqli_query($conexao, $sql);
    //cada valor dos resultados é associado ao nome da coluna no banco
    $colunas = mysqli_fetch_assoc($resultado);
    
    echo $colunas['nome'];
    //se o numero de linhas encontradas no banco for maior que zero
    //se houver alguma pessoa com o cpf e senha
    if(mysqli_num_rows($resultado) > 0){
        session_start(); //inicia sessão

        //variáveis de sessão
        $_SESSION['usuario'] = $colunas['nome'];
        $_SESSION['cpf'] = $colunas['cpf'];
        $_SESSION['senha'] = $colunas['senha'];

        header('location:../principal.php');
    }else{
        header('location:../index.php?erro=1');
    }
    
?>  