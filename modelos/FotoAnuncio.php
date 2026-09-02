<?php
require_once 'classes/bancoDeDados.php';
require_once 'Interface.php';

class FotoAnuncio implements ModelInterface{
    private int $codigo_foto_anuncio;
    private int $codigo_anuncio;
    private string $foto_anuncio;

    public function colocar_dados($dados){
        $this->codigo_foto_anuncio = (int) (isset($dados['codigo_foto_anuncio']) ? (int) intval($dados['codigo_foto_anuncio'], 10):0);
        $this->codigo_anuncio = (int) (isset($dados['codigo_anuncio']) ? (int) intval($dados['codigo_anuncio'], 10):0);
        $this->foto_anuncio = (string) (isset($dados['foto_anuncio']) ? (string) $dados['foto_anuncio']:'');
    }

    public function tabela(){
        return (string) 'foto_anuncio';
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