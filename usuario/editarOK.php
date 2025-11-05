<?php
include_once '../class/usuarioDAO.class.php';
include_once '../class/usuarioclass.php';
// echo "<pre>";
//print_r($_POST);
$objUsuario = new Usuario();
$objUsuario->setUniversal("nome",$_POST['nome']);
$objUsuario->setUniversal("email",$_POST['email']);
$objUsuario->setUniversal("senha",$_POST['senha']);
$objUsuario->setUniversal("id",$_POST['id']);

$objUsuarioDAO = new UsuarioDAO();
if($objUsuarioDAO->editar($objUsuario)){
    header("Location: listar.php?sucesso=editar");
}
else{
    header("Location: editar.php?erro=sim");
}

?>