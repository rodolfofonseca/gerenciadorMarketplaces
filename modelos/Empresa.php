<?php
require_once 'classes/bancoDeDados.php';
require_once 'Interface.php';

class Empresa implements ModelInterface{
    private int $codigo_empresa;
    private string $nome_empresa;
    private string $cnpj_empresa;

    public function tabela(){
        return (string) 'empresa';
    }

    public function colocar_dados($dados){
        if(array_key_exists('codigo_empresa', $dados) == true){
            if($dados['codigo_empresa'] != 0){
                $this->codigo_empresa = (int) intval($dados['codigo_empresa'], 10);
            }else{
                $this->codigo_empresa = (int) 0;
            }
        }else{
            $this->codigo_empresa = (int) 0;
        }

        $this->nome_empresa = (string) (isset($dados['nome_empresa']) ? (string) strtoupper($dados['nome_empresa']):'');
        $this->cnpj_empresa = (string) (isset($dados['cnpj_empresa']) ? (string) $dados['cnpj_empresa']:'');
    }

    public function salvar_dados($dados){
        $this->colocar_dados($dados);

        if($this->codigo_empresa != 0){
            return (bool) model_update((string) $this->tabela(), ['where' => [['codigo_empresa', '===', $this->codigo_empresa]]], (array) $this->montar_array());
            }else{
            return (bool) model_insert((string) $this->tabela(), (array) $this->montar_array());
        }
    }

    public function pesquisar($filtro){
        return (array) model_one((string) $this->tabela(), (array) $filtro['filtro']);
    }

    public function pesquisar_todos($filtro){
        return (array) model_all((string) $this->tabela(), (array) $filtro['filtro'], (array) $filtro['ordenacao'], (int) $filtro['limite']);
    }

    public function montar_array(){
        $dados = (array) [];

        if($this->nome_empresa != ''){
            $dados['nome_empresa'] = (string) strtoupper($this->nome_empresa);
        }

        if($this->cnpj_empresa != ''){
            $dados['cnpj_empresa'] = (string) $this->cnpj_empresa;
        }

        return (array) $dados;
    }
}
?>