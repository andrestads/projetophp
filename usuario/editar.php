<?php
include_once '../class/usuarioDAO.class.php';
include_once '../class/usuarioclass.php';
$idusuario = $_GET['id'];
$objUsuarioDAO = new UsuarioDAO();
$retorno = $objUsuario->buscarPorID($idusuario);

?>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="editarOK.php" method="post">
        <div>
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome"
            value="<?php=$retorno['nome']; ?>">
        </div>
    <div>
        <label for="email">Email:</label>
        <input type="email" name="email" id="email"
        value="<?php=$retorno['email']; ?>">
    </div>
    <div>
        <label for="senha">Senha:</label>
        <input type="password" name="senha" id="senha"
        value="<?php=$retorno['senha']; ?>">
        <input type="hidden" name="id" value="<?php=$retorno['id']; ?>">
    </div>
    <div>
        <button type="submit">Enviar</button>
    </div>

    </form>
</body>
</html>