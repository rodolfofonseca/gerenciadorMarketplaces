<?php
require_once 'classes/bancoDeDados.php';
require_once 'modelos/Produto.php';
require_once 'modelos/CategoriaProduto.php';
require_once 'modelos/ProdutoComposicao.php';

/**
 * Rota responsável por pesquisar o produto pelo código.
 */
router_add('pesquisar_produto_codigo', function () {
    $objeto_produto = new Produto();
    $codigo_produto = (int) (isset($_REQUEST['codigo_produto']) ? (int) intval($_REQUEST['codigo_produto'], 10) : 0);
    $retorno = (array) [];

    if ($codigo_produto != 0) {
        $retorno = (array) $objeto_produto->pesquisar((array) ['filtro' => (array) ['where' => (array) [['codigo_produto', '==', $codigo_produto]]]]);
    }

    if(empty($retorno) == false){
        $codigo_empresa = (int) $retorno['codigo_empresa'];
        $codigo_produto_composiao = (int) $retorno['codigo_produto'];
        $tipo_produto = (bool) $retorno['tipo_produto'];

        if($tipo_produto == false){
            $objeto_composicao_produto = new ProdutoComposicao();
            $composicao = (array) $objeto_composicao_produto->pesquisar_composicao($codigo_empresa, $codigo_produto_composiao);

            $retorno['composicao'] = (array) $composicao;
        }
    }

    echo json_encode(['dados' => $retorno], JSON_UNESCAPED_UNICODE);
});

/**
 * Rota responsável por montar o filtro de pesquisa de produtos e realizar a pesquisa no banco de dados.
 */
router_add('pesquisar_produtos', function () {
    $objeto_produto = new Produto();

    echo json_encode(['dados' => (array) $objeto_produto->pesquisar_produtos($_REQUEST)], JSON_UNESCAPED_UNICODE);
});

/**
 * Rota responsável por salvar os dados do produto
 */
router_add('salvar_dados_produto', function () {
    $objeto_produto = new Produto();

    echo json_encode((array) $objeto_produto->salvar_dados($_REQUEST), JSON_UNESCAPED_UNICODE);
});

router_add('alterar_status_produto', function () {
    $objeto_produto = new Produto();

    echo json_encode((array) $objeto_produto->alterar_status_produto($_REQUEST), JSON_UNESCAPED_UNICODE);
});

/**
 * Rota responsável por listar todos os produtos
 */
router_add('listar_produtos', function () {
    require_once 'includes/head.php';
    ?>
    <script src="system_js/produto.js?v=<?php echo fileatime('system_js/produto.js') ?>"></script>
    <main class="app-wrapper">
        <div class="container-fluid">
            <div class="app-page-head d-flex align-items-center justify-content-between">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="/system_dashboard">
                                <i class="fi fi-rr-home"></i> Home
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Produtos</li>
                    </ol>
                </nav>
            </div>
            <div class="row">
                <div class="col-xxl-12 col-lg-12">
                    <div class="row">
                        <div class="col-lg-12 col-sm-12">
                            <div class="card overflow-hidden">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="card-title mb-0">Produtos</h6>

                                    <!-- <button class="btn btn-primary" onclick="cadastrar_produto();">
                                        <i class="fi fi-rr-plus"></i> Cadastro
                                    </button> -->
                                    <div class="btn-group" role="group">
                                        <button type="button"
                                            class="btn btn-primary waves-effect waves-light dropdown-toggle"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            Cadastro
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" onclick="cadastrar_produto('simples', '');"
                                                    style="cursor: pointer;"><i class="fi fi-rr-plus"></i> Produto
                                                    Simples</a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" onclick="cadastrar_produto('composto', '');"
                                                    style="cursor: pointer;"><i class="fi fi-rr-plus"></i> Produto
                                                    Composto</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-border-bottom-0 mb-0" id="tabela_produtos">
                                            <thead>
                                                <tr>
                                                    <th class="minw-200px">SKU</th>
                                                    <th class="minw-200px">Nome</th>
                                                    <th class="minw-100px">Categoria</th>
                                                    <th class="minw-100px">Valor Compra</th>
                                                    <th class="minw-100px">Valor Venda</th>
                                                    <th class="minw-100px">Data Cadastro</th>
                                                    <th class="minw-100px">Data Alteração</th>
                                                    <th class="minw-100px">Tipo</th>
                                                    <th class="minw-100px">Status</th>
                                                    <th class="text-end">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-center" colspan="10">NENHUM PRODUTO ENCONTRADO COM OS
                                                        FILTROS PASSADOS!</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        window.onload = () => {
            pesquisar_produto();
        }
    </script>
    <?php
    require_once 'includes/footer.php';
});

router_add('cadastro_produtos', function () {
    require_once 'includes/head.php';

    $tipo_produto = (string) (isset($_REQUEST['tipo_produto']) ? (string) $_REQUEST['tipo_produto'] : 'simples');
    $codigo_produto = (int) (isset($_REQUEST['codigo_produto']) ? (int) intval($_REQUEST['codigo_produto']) : 0);
    ?>
    <script>
        const CODIGO_EMPRESA = "<?php echo CODIGO_EMPRESA; ?>";
        const TIPO_PRODUTO = "<?php echo $tipo_produto; ?>";
        const CODIGO_PRODUTO = "<?php echo $codigo_produto; ?>";
        var QUANTIDADE_ITEM_COMPOSICAO = 0;
    </script>
    <script src="system_js/produto.js?v=<?php echo fileatime('system_js/produto.js'); ?>"></script>
    <main class="app-wrapper">
        <div class="container-fluid">
            <div class="app-page-head d-flex align-items-center justify-content-between">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="/system_dashboard">
                                <i class="fi fi-rr-home"></i> Home
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="/listar_produtos">
                                <i class="fi fi-rr-box"></i> Produtos
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Cadastro Produtos</li>
                    </ol>
                </nav>
            </div>
            <div class="row">
                <div class="col-xxl-12 col-lg-12">
                    <div class="row">
                        <div class="col-lg-12 col-sm-12">
                            <div class="card overflow-hidden">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="card-title mb-0">Cadastro Produtos</h6>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-secondary w-100" onclick="retornar();">
                                            <i class="fa-solid fa-arrow-left me-2"></i>
                                            Retornar
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">SKU</label>
                                            <input type="text" class="form-control" id="sku_produto" maxlength="50"
                                                placeholder="SKU PRODUTO">
                                            <div class="invalid-feedback" id="div_sku_produto">SKU é um campo obrigatório.
                                            </div>
                                        </div>
                                        <div class="col-md-9 mb-3">
                                            <label class="form-label">Nome Produto</label>
                                            <input type="text" class="form-control text-uppercase" id="nome_produto"
                                                maxlength="150" placeholder="NOME DO PRODUTO">
                                            <div class="invalid-feedback" id="div_nome_produto">Descrição é um campo
                                                obrigatório.</div>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label class="form-label">Descrição</label>
                                            <textarea class="form-control" id="descricao_produto"
                                                placeholder="DESCRIÇÃO DO PRODUTO"></textarea>
                                        </div>
                                        <div class="col-2 mb-3">
                                            <label class="form-label">Valor Compra</label>
                                            <input type="text" class="form-control" id="valor_compra" sistema-mask="moeda">
                                        </div>
                                        <div class="col-2 mb-3">
                                            <label class="form-label">Valor Venda</label>
                                            <input type="text" class="form-control" id="valor_venda" sistema-mask="moeda">
                                        </div>
                                        <div class="col-3 mb-3">
                                            <label class="form-label">Categoria</label>
                                            <select class="form-control select2" id="categoria_produto">
                                                <option value="">Selecione uma Opção</option>
                                            </select>
                                            <div class="invalid-feedback" id="div_categoria_produto">Categoria é um campo
                                                obrigatório.</div>
                                        </div>
                                        <div class="col-2 mb-3">
                                            <label class="form-label">Status</label>
                                            <select class="form-control" id="status_produto">
                                                <option value="1">ATIVO</option>
                                                <option value="0">INATIVO</option>
                                            </select>
                                        </div>
                                        <br />
                                        <?php
                                        if ($tipo_produto == 'simples') {
                                            require_once 'includes/botao_cadastro.php';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
            if ($tipo_produto == 'composto') {
                ?>
                <br />
                <div class="row">
                    <div class="col-xxl-12 col-lg-12">
                        <div class="row">
                            <div class="col-lg-12 col-sm-12">
                                <div class="card overflow-hidden">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h6 class="card-title mb-0">Dados composição</h6>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-light w-100" data-bs-toggle="modal"
                                                data-bs-target="#adicionar_dados_produto_composicao">
                                                <i class="fi fi-rr-plus me-2"></i>
                                                Adicionar Produto
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-border-bottom-0 mb-0"
                                                    id="tabela_produtos_composicao">
                                                    <thead>
                                                        <tr>
                                                            <th class="minw-100px text-center">SKU</th>
                                                            <th class="minw-350px text-center">Nome</th>
                                                            <th class="minw-50px text-center">Quantidade</th>
                                                            <th class="minw-100px text-center">Remover</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td class="text-center" colspan="10">NENHUM PRODUTO ADICIONADO NA
                                                                COMPOSIÇÃO!</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br />
                <div class="row">
                    <div class="col-xxl12 col-lg-12">
                        <div class="row">
                            <div class="col-lg-12 col-sm-12">
                                <div class="card overflow-hidden">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h6 class="card-title mb-0">Ações</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <?php
                                            require_once 'includes/botao_cadastro.php';
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
            ?>
        </div>
    </main>

    <div class="modal fade" id="adicionar_dados_produto_composicao" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Pesquisa de Produtos</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">SKU</label>
                            <input type="text" class="form-control" id="sku_produto_adicionar_composicao" maxlength="50"
                                placeholder="SKU PRODUTO">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nome Produto</label>
                            <input type="text" class="form-control text-uppercase" id="nome_produto_adicionar_composicao"
                                maxlength="150" placeholder="NOME DO PRODUTO">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">&nbsp;</label>
                            <br />
                            <button class="btn btn-primary" id="btn_pesquisar_produto_composicao"
                                onclick="pesquisar_produtos_composicao();"><i class="fa fa-search"></i>Pesquisar</button>
                        </div>
                    </div>
                    <br />
                    <div class="row">
                        <div class="table-responsive">
                            <table class="table table-striped table-border-bottom-0 mb-0"
                                id="tabela_produtos_sku_simples_composicao">
                                <thead>
                                    <tr>
                                        <th class="minw-100px text-center">SKU</th>
                                        <th class="minw-200px text-center">Nome</th>
                                        <th class="minw-100px text-center">Adicionar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center" colspan="10">CLIQUE EM PESQUISAR PARA
                                            PESQUISAR PRODUTOS!</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light waves-effect waves-light"
                        data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.onload = async () => {
            await pesquisar_categoria_produto();

            if (CODIGO_PRODUTO != '' && CODIGO_PRODUTO != '0') {
                await pesquisar_dados_produto();

                if(TIPO_PRODUTO == 'composto'){
                    // await pesquisar_produtos_composicao();
                }
            }
        }
    </script>
    <?php
    require_once 'includes/footer.php';
});
?>