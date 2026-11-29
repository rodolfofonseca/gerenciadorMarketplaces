<?php
require_once 'classes/bancoDeDados.php';
require_once 'Interface.php';
require_once 'Mensagens.php';
require_once 'ProdutoComposicao.php';

class Produto implements ModelInterface
{
    private int $codigo_produto;
    private int $codigo_empresa;
    private int $codigo_categoria_produto;
    private string $sku_produto;
    private string $nome_produto;
    private string $descricao_produto;
    private float $valor_compra;
    private float $valor_venda;
    private string $foto_produto;
    private bool $status_produto;
    private bool $tipo_produto;
    private string $data_cadastro;
    private string $data_atualizacao;
    private mixed $mensagens;
    private array $produtos_composicao;


    //TIPO_PRODUTO = FALSE = SIMPLES
    //TIPO_PRODUTO = TRUE = COMPOSTO
    public function __construct()
    {
        $this->mensagens = new Mensagens();
    }

    public function tabela()
    {
        return (string) 'produto';
    }

    public function colocar_dados($dados)
    {
        $this->codigo_produto = (isset($dados['codigo_produto']) ? (int) intval($dados['codigo_produto'], 10) : 0);
        $this->codigo_empresa = (isset($dados['codigo_empresa']) ? (int) intval($dados['codigo_empresa'], 10) : 0);
        $this->codigo_categoria_produto = (isset($dados['codigo_categoria_produto']) ? (int) intval($dados['codigo_categoria_produto'], 10) : 0);
        $this->sku_produto = (string) (isset($dados['sku_produto']) ? (string) $dados['sku_produto'] : '');
        $this->nome_produto = (string) (isset($dados['nome_produto']) ? (string) strtoupper($dados['nome_produto']) : '');
        $this->descricao_produto = (string) (isset($dados['descricao_produto']) ? (string) $dados['descricao_produto'] : '');
        $this->valor_compra = (float) (isset($dados['valor_compra']) ? (float) floatval(str_replace(',', '.', $dados['valor_compra'])) : 0);
        $this->valor_venda = (float) (isset($dados['valor_venda']) ? (float) floatval(str_replace(',', '.', $dados['valor_venda'])) : 0);
        $this->foto_produto = (string) (isset($dados['foto_produto']) ? (string) $dados['foto_produto'] : 'img/produto-default.png');
        $this->status_produto = (bool) (isset($dados['status_produto']) ? (bool) filter_var($dados['status_produto'], FILTER_VALIDATE_BOOLEAN) : true);
        $this->tipo_produto = (bool) (isset($dados['tipo_produto']) ? (bool) filter_var($dados['tipo_produto'], FILTER_VALIDATE_BOOLEAN) : false);
        $this->data_cadastro = (string) (isset($dados['data_cadastro']) ? (string) model_date($dados['data_cadastro']) : '');
        $this->data_atualizacao = (string) (isset($dados['data_atualizacao']) ? (string) model_date($dados['data_atualizacao']) : '');
        $this->produtos_composicao = (isset($dados['produtos_composicao']) ? (array) json_decode($dados['produtos_composicao'], true) : []);
    }

    public function salvar_dados($dados)
    {
        $this->colocar_dados($dados);
        $array_retorno = (array) [];

        if ($this->codigo_produto != 0) {
            $retorno_update = (bool) model_update((string) $this->tabela(), (array) ['where' => (array) [(array) ['codigo_produto', '==', (int) $this->codigo_produto]]], (array) $this->montar_array());
            if ($retorno_update == true) {
                $array_retorno = (array) ['status' => (bool) true, 'mensagem' => $this->mensagens->sucesso(1)];
            } else {
                $array_retorno = (array) ['status' => (bool) false, 'mensagem' => $this->mensagens->erro(2)];
            }
        } else {
            $dados_banco = (array) $this->montar_array();
            $dados_banco['data_cadastro'] = (string) model_date();
            $dados_banco['foto_produto'] = (string) 'img/produto-default.png';

            $filtro_pesquisa = (array) ['filtro' => (array) ['where' => (array) [['codigo_empresa', '==', $this->codigo_empresa], ['sku_produto', '==', $this->sku_produto]]]];
            $retorno_pesquisa = (array) $this->pesquisar($filtro_pesquisa);

            if (empty($retorno_pesquisa) == false) {
                $array_retorno = (array) ['status' => (bool) false, 'mensagem' => (string) 'SKU já cadastrado!'];
            }

            $retorno = (array) model_insert((string) $this->tabela(), $dados_banco, false, 'codigo_produto');

            if (empty($retorno) == false) {
                $this->codigo_produto = (int) intval($retorno['retorno']['id'], 10);

                if ($this->codigo_produto != 0) {
                    $array_retorno = (array) ['status' => (bool) true, 'mensagem' => $this->mensagens->sucesso(1), 'codigo' => $this->codigo_produto];
                } else {
                    $array_retorno = (array) ['status' => (bool) false, 'mensagem' => $this->mensagens->erro(1)];
                }
            } else {
                $array_retorno = (array) ['status' => (bool) false, 'mensagem' => $this->mensagens->erro(2)];
            }
        }

        if(empty($this->produtos_composicao) == false){
            $objeto_produto_composicao = new ProdutoComposicao();
            $retorno_produto_composicao = (bool) true;

            
            foreach($this->produtos_composicao as $produto_composicao){
                $retorno_produto = (array) $this->pesquisar((array) ['filtro' => (array) ['where' => (array)[(array) ['codigo_empresa', '==', (int) $this->codigo_empresa], (array) ['sku_produto', '==', (string) $produto_composicao['sku_produto']]]]]);

                if(empty($retorno_produto) == false){
                    $produto_composicao['codigo_produto'] = (int) $this->codigo_produto;
                    $produto_composicao['codigo_composicao'] = (int) $retorno_produto['codigo_produto'];
                    $retorno_produto_composicao = (bool) $objeto_produto_composicao->cadastro_alteracao_produto_composicao((array) $produto_composicao);
                }
            }

            if($retorno_produto_composicao == true){
                return (array) $array_retorno;
            }else{
                return (array) ['status' => (bool) false, 'mensagem' => (string) $this->mensagens->erro(3)];
            }
        }else{
            return $array_retorno;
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

        if ($this->codigo_empresa != 0) {
            $dados['codigo_empresa'] = (int) $this->codigo_empresa;
        }

        if ($this->codigo_categoria_produto != 0) {
            $dados['codigo_categoria_produto'] = (int) $this->codigo_categoria_produto;
        }

        if ($this->sku_produto != '') {
            $dados['sku_produto'] = (string) $this->sku_produto;
        }

        if ($this->nome_produto != '') {
            $dados['nome_produto'] = (string) $this->nome_produto;
        }

        if ($this->descricao_produto != '') {
            $dados['descricao_produto'] = (string) $this->descricao_produto;
        }

        if ($this->valor_compra != 0) {
            $dados['valor_compra'] = (float) $this->valor_compra;
        }

        if ($this->valor_venda != 0) {
            $dados['valor_venda'] = (float) $this->valor_venda;
        }

        if ($this->data_cadastro != '') {
            $dados['data_cadastro'] = (string) $this->data_cadastro;
        }

        if ($this->data_atualizacao != '') {
            $dados['data_atualizacao'] = (string) $this->data_atualizacao;
        } else {
            $dados['data_atualizacao'] = (string) model_date();
        }

        $dados['status_produto'] = (bool) $this->status_produto;
        $dados['tipo_produto'] = (bool) $this->tipo_produto;

        return (array) $dados;
    }

    /**
     * Função responsável por pesquisar os produtos cadastrados para a empresa
     * @param array $dados
     * @return array
     */
    private function pesquisar_produto($dados)
    {
        $query = (string) 'select p.codigo_produto, p.sku_produto, p.nome_produto, p.descricao_produto, COALESCE(p.valor_compra, CAST(0 AS NUMERIC(10,2))) AS valor_compra, COALESCE(p.valor_venda, CAST(0 AS NUMERIC(10,2))) AS valor_venda, p.foto_produto, p.status_produto, p.tipo_produto, p.data_cadastro, p.data_atualizacao, c.descricao_categoria_produto from produto p, categoria_produto c where p.codigo_categoria_produto = c.codigo_categoria_produto and p.codigo_empresa = :codigo_empresa and p.nome_produto like :nome_produto and p.sku_produto like :sku_produto order by p.codigo_produto desc limit 100;';

        return (array) model_query($query, $dados);
    }

    /**
     * Função responsável por validar os filtros de pesquisa e realizar a pesquisa na base de dados
     * @param mixed $dados
     * @return array
     */
    public function pesquisar_produtos($dados)
    {
        $retorno = (array) [];
        $filtro_montando = (array) [];

        $codigo_empresa = (int) (isset($dados['codigo_empresa']) ? (int) intval($dados['codigo_empresa']) : 0);
        $sku_produto = (string) (isset($dados['sku_produto']) ? (string) $dados['sku_produto'] : '');
        $nome_produto = (string) (isset($dados['nome_produto']) ? (string) strtoupper($dados['nome_produto']) : '');
        $status_produto = (bool) (isset($dados['status_produto']) ? (bool) filter_var($dados['status_produto'], FILTER_VALIDATE_BOOLEAN) : true);
        $tipo_produto = (bool) (isset($dados['tipo_produto']) ? (bool) filter_var($dados['tipo_produto'], FILTER_VALIDATE_BOOLEAN) : true);
        $tipo_pesquisa = (string) (isset($dados['tipo_pesquisa']) ? (string) $dados['tipo_pesquisa'] : 'simples');


        if ($codigo_empresa != 0) {
            array_push($filtro_montando, ['codigo_empresa', '===', (int) $codigo_empresa]);
            array_push($filtro_montando, ['sku_produto', 'like', (string) $sku_produto]);
            array_push($filtro_montando, ['nome_produto', 'like', (string) $nome_produto]);
        }

        if (empty($filtro_montando) == false) {
            if($tipo_pesquisa == 'simples'){
                $retorno = (array) $this->pesquisar_produto((array) ['codigo_empresa' => $codigo_empresa, 'sku_produto' => (string) '%' . $sku_produto . '%', 'nome_produto' => (string) '%' . $nome_produto . '%']);
            }else{
                array_push($filtro_montando, ['status_produto', '===', (bool) $status_produto]);
                array_push($filtro_montando, ['tipo_produto', '===', (bool) $tipo_produto]);

                $retorno = (array) $this->pesquisar_todos((array) ['filtro' => (array) ['where' => (array) $filtro_montando], 'ordenacao' => (array) [['nome_produto', 'ASC']], 'limite' => (int) 0]);
            }
        }

        return (array) $retorno;
    }

    /**
     * Função responsável por alterar o status do produto
     * @param mixed $dados
     * @return array
     */
    public function alterar_status_produto($dados){
        $this->colocar_dados($dados);

        $retorno_update = (bool) model_update((string) $this->tabela(), (array) ['where' => (array) [(array) ['codigo_produto', '==', (int) $this->codigo_produto]]], (array) ['status_produto' => (bool) $this->status_produto]);

        if ($retorno_update == true) {
            return (array) ['status' => (bool) true, 'mensagem' => $this->mensagens->sucesso(1)];
        } else {
            return (array) ['status' => (bool) false, 'mensagem' => $this->mensagens->erro(2)];
        }
    }
}
?>