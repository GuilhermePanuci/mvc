<?php
namespace controller;

use service\ClienteService;
use template\ClienteTemp;
use template\ITemplate;

class Aluno
{
    private ITemplate $template;
    public function __construct()
    {
        $this->template = new ClienteTemp();
    }

    public function listar()
    {
        $service = new ClienteService();
        $resultado = $service->listarAluno();
        $this->template->layout("\\public\\cliente\\listar.php",$resultado);
    }
    public function inserir()
    {
        $nome = $_POST["nome"];
        $service = new ClienteService();
        $resultado = $service->inserir($nome);
        header("location: /MVC/alunos/lista?info=1");
    }
    public function formulario()
    {
        $this->template->layout("\\public\\cliente\\form.php");
    }
    public function alterarForm()
    {
        $id=$_GET["id"];
        $service = new ClienteService();
        $resultado = $service->listarId($id);

        $this->template->layout("\\public\\cliente\\form.php",$resultado);
    }
    public function deletar(){
    $id = $_GET["id"];
    $service = new ClienteService();
    $service->deletar($id);
    header("location: /MVC/alunos/lista");
    exit;
    }

}