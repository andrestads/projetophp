<?php
include_once 'usuarioclass.php';

class UsuarioDAO{
    private $conexao;

    public function __construct(){
        $this->conexao = new PDO(
            "mysql:host=localhost;dbname=php",
            "root",""
        );
    }

    public function inserir(usuario $usuario){
    $sql $this->conexao->prepare("
    INSERT INTO usuario (nome,email,senha)
    VALUES (:nome,:email,:senha)");
    $sql->bindValue(":nome",$usuario->getUniversal("nome"));
    $sql->bindValue(":email",$usuario->getUniversal("email"));
    $sql->bindValue(":senha",$usuario->getUniversal("senha"));
    return $sql->execute();
    }
    
    public function listar(){
        $sql $this->conexao->prepare("
        SELECT * FROM usuario
        ");
        $sql->execute();
        return $sql->fetchAll();
    }

    public function buscarPorId($id){
        $sql $this->conexao->prepare("
        SELECT * FROM usuario
        ");
        $sql->bindValue(":id",$id);
        $sql->execute();
        return $sql->fetch();
    }
    public function editar(usuario $usuario){
    $sql $this->conexao->prepare("
    UPDATE usuario SET nome=:nome, email=:email, senha=:senha
    WHERE id=:id ");
    $sql->bindValue(":nome",$usuario->getUniversal("nome"));
    $sql->bindValue(":email",$usuario->getUniversal("email"));
    $sql->bindValue(":senha",$usuario->getUniversal("senha"));
    $sql->bindValue(":id",$usuario->getUniversal("id"));
    return $sql->execute();
    }
}
