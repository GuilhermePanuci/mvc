<?php
namespace service;

use dao\mysql\AlunoDAO;

class ClienteService extends AlunoDAO{
    public function listarAluno(){
        
        return parent::listar();
    }
    public function inserir($nome){
        return parent::inserir($nome);
    }
    public function alterar($id, $nome){
        return parent::alterar($id, $nome);
    }
    public function listarId($id){
        return parent::listarId($id);
    }
    public function deletar($id){
    return $this->dao->deletar($id);
    }

}