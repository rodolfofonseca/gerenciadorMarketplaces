<?php
require_once 'classes/bancoDeDados.php';
require_once 'Interface.php';
require_once 'Mensagens.php';

class ProdutoComposicao implements ModelInterface{
    private int $codigo_produto_composicao;
    private int $codigo_produto;
    private int $codigo_composicao;
    private int $quantidade_item;

    public function tabela(){
        return (string) 'produto_composicao';
    }

    public function colocar_dados($dados){
        $this->codigo_produto_composicao = (int) (isset($dados['codigo_produto_composicao']) ? (int) intval($dados['codigo_produto_composicao'], 10):0);
        $this->codigo_produto = (int) (isset($dados['codigo_produto']) ? (int) intval($dados['codigo_produto'], 10):0);
        $this->codigo_composicao = (int) (isset($dados['codigo_composicao']) ? (int) intval($dados['codigo_composicao'], 10):0);
        $this->quantidade_item = (int) (isset($dados['quantidade_item']) ? (int) intval($dados['quantidade_item'], 10):0);
    }

    public function salvar_dados($dados){
        $this->colocar_dados($dados);

        if($this->codigo_produto_composicao != 0){
            return (array) model_update((string) $this->tabela(), (array) ['where' => (array) [(array) ['codigo_produto_composicao', '==', (int) $this->codigo_produto_composicao]]], (array) $this->montar_array());
        }else{
            $retorno_update = (array) model_insert((string) $this->tabela(), (array) $this->montar_array(), false, 'codigo_produto_composicao');
            
            if(empty($retorno_update) == false){
                $this->codigo_produto_composicao = (int) intval($retorno_update['retorno']['id'], 10);

                if($this->codigo_produto_composicao != 0){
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
        return (array) model_one((string) $this->tabela(), (array) $filtro['filtro']);
    }

    public function pesquisar_todos($filtro){
        return (array) model_all((string) $this->tabela(), (array) $filtro['filtro'], (array) $filtro['ordenacao'], (int) $filtro['limite']);
    }

    public function montar_array(){
        $dados = (array) [];
        
        if($this->codigo_produto != 0){
            $dados['codigo_produto'] = (int) $this->codigo_produto;
        }

        if($this->codigo_composicao != 0){
            $dados['codigo_composicao'] = (int) $this->codigo_composicao;
        }

        if($this->quantidade_item != 0){
            $dados['quantidade_item'] = (int) $this->quantidade_item;
        }

        return (array) $dados;
    }

    /**
     * Função responsável por pesquisar as informações do produto com composição e salvar as informações na base de dados
     * @param mixed $dados
     * @return bool
     */
    public function cadastro_alteracao_produto_composicao($dados){
        $retorno_pesquisa = (array) $this->pesquisar((array) ['filtro' => (array) ['where' => (array) [(array) ['codigo_produto', '==', (int) $dados['codigo_produto']], (array) ['codigo_composicao', '==', $dados['codigo_composicao']]]]]);

        if(empty($retorno_pesquisa) == false){
            $retorno_pesquisa['quantidade_item'] = (int) $dados['quantidade_item'];
            return (bool) $this->salvar_dados($retorno_pesquisa);
        }else{
            return (bool) $this->salvar_dados($dados);
        }
    }

    /**
     * Função responsável por pesquisar os dados da composicação, quando o produto for do tipo composicação
     * @param mixed $codigo_empresa
     * @param mixed $codigo_produto
     * @return array
     */
    public function pesquisar_composicao($codigo_empresa, $codigo_produto){
        $sql = "SELECT p.codigo_produto, p.sku_produto, p.nome_produto, p.foto_produto, c.quantidade_item FROM produto_composicao AS c INNER JOIN produto AS p ON c.codigo_composicao = p.codigo_produto WHERE p.codigo_empresa = :codigo_empresa AND c.codigo_produto = :codigo_produto";

        $dados = (array) ['codigo_empresa' => (int) $codigo_empresa, 'codigo_produto' => (int) $codigo_produto];

        return (array) model_query((string) $sql, (array) $dados);
    }
}
?>