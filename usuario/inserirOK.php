<?php
include_once '../class/usuarioDAO.class.php';
include_once '../class/usuarioclass.php';
// echo "<pre>";
//print_r($_POST);
$objUsuario = new Usuario();
$objUsuario->setUniversal("nome",$_POST['nome']);
$objUsuario->setUniversal("email",$_POST['email']);
$objUsuario->setUniversal("senha",$_POST['senha']);

$objUsuarioDAO = new UsuarioDAO();
if($objUsuarioDAO->inserir($objUsuario)){
    //echo "Usuário inserido com sucesso!";
    header("Location: listar.php?sucesso=inserir");
}
else{
    header("Location: inserir.php?erro=sim");
}

?>