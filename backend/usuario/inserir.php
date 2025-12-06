<?php
include '../conexao.php';

//receber os dados do frontend
$nome = $_REQUEST['nome'];
$email = $_REQUEST['email'];
$cpf = $_REQUEST['cpf'];
$senha = $_REQUEST['senha'];

//script SQL de inserção
$sql = " INSERT INTO usuario(nome, email, cpf, senha)
VALUES ('$nome','$email','$cpf','$senha') ";

$resultado = mysqli_query($conexao, $sql);

session_start();
$_SESSION['mensagem'] = " cadastrado com Sucesso";

header('Location:../../principal.php');

?>
