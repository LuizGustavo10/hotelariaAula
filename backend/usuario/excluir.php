<?php

include '../conexao.php';
$id = $_REQUEST['id'];

$sql = "DELETE FROM usuario WHERE id='$id' ";
$resultado = mysqli_query($conexao, $sql);

session_start();
$_SESSION['mensagem'] = "Excluído com sucesso!";

//mandar
header('Location:../../principal.php');

?>