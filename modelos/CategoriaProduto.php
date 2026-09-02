<?php
require_once 'classes/bancoDeDados.php';
require_once 'Interface.php';

class CategoriaProduto implements ModelInterface{
    private int $codigo_categoria_produto;
    private int $codigo_empresa;
    private string $descricao_categoria_produto;
    private bool $status_categoria_produto;
    private string $data_cadastro;

    public function tabela(){
        return (string) 'categoria_produto';
    }

    public function colocar_dados($dados){
        $this->codigo_categoria_produto = (int) (isset($dados['codigo_categoria_produto']) ? (int) intval($dados['codigo_categoria_produto'], 10):0);
        $this->codigo_empresa = (int) (isset($dados['codigo_empresa']) ? (int) intval($dados['codigo_empresa'], 10):0);
        $this->descricao_categoria_produto = (string) (isset($dados['descricao_categoria_produto']) ? (string) $dados['descricao_categoria_produto']:'');
        $this->status_categoria_produto = (bool) (isset($dados['status_categoria_produto']) ? (bool) filter_var($dados['status_categoria_produto'], FILTER_VALIDATE_BOOLEAN):true);
        $this->data_cadastro = (string) (isset($dados['data_cadastro']) ? (string) model_date($dados['data_cadastro']):'');
    }

    public function salvar_dados($dados){
        $this->colocar_dados($dados);

        if($this->codigo_categoria_produto != 0){
            return (bool) model_update((string) $this->tabela(), (array) ['where' => (array) [(array) ['codigo_categoria_produto', '==', (int) $this->codigo_categoria_produto]]], (array) $this->montar_array());
        }else{
            $modelo = (array) $this->montar_array();
            $modelo['data_cadastro'] = model_date();
            $retorno = (array) model_insert((string) $this->tabela(), (array) $modelo, false, 'codigo_categoria_produto');

            if(empty($retorno) == false){
                $this->codigo_categoria_produto = (int) intval($retorno['retorno']['id'], 10);

                if($this->codigo_categoria_produto != 0){
                    return (bool) true;
                }else{
                    return (bool) false;
                }
            }else{
                return (bool) false;
            }
        }
    }

    public function pesquisar($filtro){
        return (array) model_one((string) $this->tabela(), (array) $filtro['limite']);
    }

    public function pesquisar_todos($filtro){
        return (array) model_all((string) $this->tabela(), (array) $filtro['filtro'], (array) $filtro['ordenacao'], (int) $filtro['limite']);
    }

    public function montar_array(){
        $dados = (array) [];

        if($this->codigo_empresa != 0){
            $dados['codigo_empresa'] = (int) $this->codigo_empresa;
        }

        if($this->descricao_categoria_produto != ''){
            $dados['descricao_categoria_produto'] = (string) strtoupper($this->descricao_categoria_produto);
        }

        if($this->data_cadastro != ''){
            $dados['data_cadastro'] = (string) $this->data_cadastro;
        }

        $dados['status_categoria_produto'] = (bool) $this->status_categoria_produto;

        return (array) $dados;
    }
}

?>