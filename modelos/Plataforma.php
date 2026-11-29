<?php
require_once 'classes/bancoDeDados.php';
require_once 'Interface.php';

class Plataforma implements ModelInterface{
    private int $codigo_plataforma;
    private int $codigo_empresa;
    private string $nome_plataforma;
    private string $cnpj_plataforma;
    private string $access_token;
    private string $refresh_token;
    private string $ult_atualizacao;
    private string $validade_token;

    public function tabela(){
        return (string) 'plataforma';
    }

    public function colocar_dados($dados){
        $this->codigo_plataforma = (int) (isset($dados['codigo_plataforma']) ? (int) intval($dados['codigo_plataforma'], 10):0);
        $this->codigo_empresa = (int) (isset($dados['codigo_empresa']) ? (int) intval($dados['codigo_empresa'], 10):0);
        $this->nome_plataforma = (string) (isset($dados['nome_plataforma']) ? (string) $dados['nome_plataforma']:'');
        $this->cnpj_plataforma = (string) (isset($dados['cnpj_plataforma']) ? (string) $dados['cnpj_plataforma']:'');
        $this->access_token = (string) (isset($dados['access_token']) ? (string) $dados['access_token']:'');
        $this->refresh_token = (string) (isset($dados['refresh_token']) ? (string) $dados['refresh_token']:'');
    }

    public function salvar_dados($dados)
    {
        $this->colocar_dados($dados);

        if($this->codigo_plataforma == 0){
            $retorno = (array) model_insert((string) $this->tabela(), (array) $this->montar_array(), false, 'codigo_plataforma');
            
            if(empty($retorno) == false){
                $this->codigo_plataforma = (int) intval($retorno['retorno']['id'], 10);

                if($this->codigo_empresa != 0){
                    return (bool) true;
                }else{
                    return (bool) false;
                }
            }else{
                return (bool) false;
            }
        }else{
            return model_update((string) $this->tabela(), (array) ['where' => (array) [(array) ['codigo_plataforma', '==', (int) $this->codigo_plataforma]]], (array) $this->montar_array());
        }
    }

    public function pesquisar($filtro)
    {
        return (array) model_one((string) $this->tabela(), (array) $filtro['filtro']);
    }

    public function pesquisar_todos($filtro)
    {
        return (array) model_all((string) $this->tabela(), (array) $filtro['filtro'], (array) $filtro['ordenacao'], (int) $filtro['limite']);
    }

    public function montar_array()
    {
        $dados = (array) [];

        if($this->codigo_empresa != 0){
            $dados['codigo_empresa'] = (int) $this->codigo_empresa;
        }

        if($this->nome_plataforma != ''){
            $dados['nome_plataforma'] = (string) $this->nome_plataforma;
        }

        if($this->cnpj_plataforma != ''){
            $dados['cnpj_plataforma'] = (string) $this->cnpj_plataforma;
        }

        if($this->access_token != ''){
            $dados['access_token'] = (string) $this->access_token;
        }

        if($this->refresh_token != ''){
            $dados['refresh_token'] = (string) $this->refresh_token;
        }

        return $dados;
    }
}
?>