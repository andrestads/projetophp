<?php
include_once "../class/usuarioDAO.class.php";
$objUsuarioDAO = new UsuarioDAO();
$retorno = $objUsuarioDAO->listar();
if(isset($_GET['sucesso'])){
    echo "<h2>Usuário inserido com sucesso!</h2>";
}

?>
<table border>
    <thead>
        <th>Id</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Senha</th>
        <th colspan="2">Ações</th>
    </thead>
    <tbody>
        <?php
        foreach($retorno as $linha){
        ?>
            <tr>
                <td><?php=$linha['id']; ?></td>
                <td><?php=$linha['nome']; ?></td>
                <td><?php=$linha['email']; ?></td>
                <td><?php=$linha['senha']; ?></td>
                <td><a href="editar.php?id=<?php=$linha['id']; ?>">Editar</a></td>
                <td><a href="excluir.php?id=<?php=$linha['id']; ?>">Excluir</a></td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>