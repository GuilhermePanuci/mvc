<?php
namespace generic;

class Controller{
    private $arrChamadas=[];
    public function __construct()
    {
        $this->arrChamadas = [
            "alunos/lista" =>new Acao("Aluno","listar"),
            "alunos/formulario" =>new Acao("Aluno","formulario"),
            "alunos/formularioalterar" =>new Acao("Aluno","alterarForm"),
            "alunos/inserir" =>new Acao("Aluno","inserir"),
            "alunos/deletar" => new Acao("Aluno", "deletar")

        ];
    }

    public function verificarChamadas($rota){

        if(isset($this->arrChamadas[$rota])){

            $acao = $this->arrChamadas[$rota];
            $acao->executar();
            return ;
        }

        echo "Rota não existe!";
    }

}