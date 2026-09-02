<?php
require_once 'classes/bancoDeDados.php';
require_once 'Interface.php';

class Anuncio implements ModelInterface{
    public function colocar_dados($dados){
    }

    public function tabela(){
        return (string) 'anuncio';
    }

    public function salvar_dados($dados){

    }

    public function pesquisar($filtro){
        return (array) model_one((string) $this->tabela(), (array) $filtro['filtro']);
    }

    public function pesquisar_todos($filtro){
        return (array) model_all((string) $this->tabela(), (array) $filtro['filtro'], (array) $filtro['ordenacao'], (int) $filtro['limite']);
    }

    #[Override]
    public function montar_array()
    {
        throw new \Exception('Not implemented');
    }
}
?>