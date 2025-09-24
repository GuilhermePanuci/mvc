<?php
namespace dao\mysql;

use dao\IAlunoDAO;
use generic\MysqlFactory;

class AlunoDAO extends MysqlFactory implements IAlunoDAO{

    public function listar(){
        $sql = "select id,nome from alunos";
        $retorno = $this->banco->executar($sql);
        return $retorno;
    }
    public function listarId($id){
        $sql = "select id,nome from alunos where id=:id";
        $param = [
            ":id" =>$id
        ];
        $retorno = $this->banco->executar($sql,$param);
        return $retorno;
    }
    public function inserir($nome){
        $sql = "insert into alunos (nome) values (:nome);";
        $param=[
            ":nome" => $nome
        ];
        $retorno = $this->banco->executar($sql,$param);
        return $retorno;
    }
    public function alterar($id,$nome){
        $sql = "update alunos set nome=:nome where id=:id";
        $param=[
            ":nome" => $nome,
            ":id" => $id
        ];
        $retorno = $this->banco->executar($sql,$param);
        return $retorno;
    }
    public function deletar($id){
    $sql = "DELETE FROM alunos WHERE id=:id";
    $param = [
        ":id" => $id
    ];
    $retorno = $this->banco->executar($sql, $param);
    return $retorno;
    }

}