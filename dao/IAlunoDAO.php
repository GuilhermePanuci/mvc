<?php
namespace dao;

interface IAlunoDAO{
    public function listar();
    public function inserir($nome);
    public function listarId($id);
    public function alterar($id,$nome);
}