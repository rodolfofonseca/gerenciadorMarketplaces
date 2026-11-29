<?php
require_once 'classes/bancoDeDados.php';
require_once 'modelos/Anuncio.php';
require_once 'modelos/FotoAnuncio.php';

/**
 * Rota responsável por montar o filtro e pesquisar os anuncios da empresa
 */
router_add('pesquisar_anuncios', function(){
    $objeto_anuncio = new Anuncio();
    $objeto_foto_anuncio = new FotoAnuncio();

    $filtro = (array) ['filtro' => (array) [], 'ordenacao' => (array) [], 'limite'=> 0];
    $filtro_montando = (array) [];
    $retorno = (array) [];

    $codigo_empresa = (int) (isset($_REQUEST['codigo_empresa']) ? (int) intval($_REQUEST['codigo_empresa'], 10):0);
    $mlb_anuncio = (string) (isset($_REQUEST['mlb_anuncio']) ? (string) $_REQUEST['mlb_anuncio']:'');
    $sku_anuncio = (string) (isset($_REQUEST['sku_anuncio']) ? (string) $_REQUEST['sku_anuncio']:'');
    $status_anuncio = (string) (isset($_REQUEST['status_anuncio']) ? (string) $_REQUEST['status_anuncio']:'');
    $limite_pesquisa = (int) (isset($_REQUEST['limite_pesquisa']) ? (int) intval($_REQUEST['limite_pesquisa'], 10):10);
    $ordenacao_pesquisa = (string) (isset($_REQUEST['ordenacao_pesquisa']) ? (string) $_REQUEST['ordenacao_pesquisa']:'QUANTIDADE_VENDAS');

    if($codigo_empresa != 0){
        array_push($filtro_montando, ['codigo_empresa', '==', $codigo_empresa]);

        if($mlb_anuncio != ''){
            array_push($filtro_montando, ['mlb_anuncio', '==', $mlb_anuncio]);
        }

        if($sku_anuncio != ''){
            array_push($filtro_montando, ['sku_anuncio', '==', $sku_anuncio]);
        }

        if($status_anuncio != ''){
            array_push($filtro_montando, ['status_anuncio', '==', filter_var($status_anuncio, FILTER_VALIDATE_BOOLEAN)]);
        }

        if($ordenacao_pesquisa != ''){
            if($ordenacao_pesquisa == 'QUANTIDADE_VENDAS'){
                $filtro['ordenacao'] = [['quantidade_venda', 'DESC']];
            }
        }

        $filtro['limite'] = (int) $limite_pesquisa;

        $filtro['filtro'] = (array) ['where' => $filtro_montando];

        $retorno_anuncios = (array) $objeto_anuncio->pesquisar_todos($filtro);

        if(empty($retorno_anuncios) == false){
            $retorno_montado = (array) [];

            foreach($retorno_anuncios as $anuncio){
                $filtro_foto = (array) ['filtro' => (array) ['where' => (array) [['codigo_anuncio', '==', $anuncio['codigo_anuncio']]]]];

                $retorno_pesquisa_foto = (array) $objeto_foto_anuncio->pesquisar($filtro_foto);

                $anuncio['foto_anuncio'] = (array) $retorno_pesquisa_foto;

                array_push($retorno_montado, $anuncio);
            }

            $retorno = (array) $retorno_montado;
        }
    }

    echo json_encode(['dados' => (array) $retorno], JSON_UNESCAPED_UNICODE);
});

/**
 * Primeira rota a ser mostrada
 */
router_add('listar_anuncios', function () {
    require_once 'includes/head.php';
    ?>
     <script src="system_js/anuncio.js?v=<?php echo fileatime('system_js/anuncio.js') ?>"></script>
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
                                    <h6 class="card-title mb-0">Anúncios</h6>
                                    <!-- <div class="btn-group" role="group">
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
                                    </div> -->
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-3 text-center">
                                            <label class="form-label">MLB</label>
                                            <input type="text" class="form-control" id="mlb_anuncio" placeholder="MLB Anúncio">
                                        </div>
                                        <div class="col-3 text-center">
                                            <label class="form-label">SKU</label>
                                            <input type="text" class="form-control" id="sku_anuncio" placeholder="SKU anúncio">
                                        </div>
                                        <div class="col-2 text-center">
                                            <label class="form-label">Status Anúncio</label>
                                            <select class="form-control" id="status_anuncio">
                                                <option value="">Todos</option>
                                                <option value="1">ATIVO</option>
                                                <option value="0">INATIVO</option>
                                            </select>
                                        </div>
                                        <div class="col-2 text-center">
                                            <label class="form-label">Limite</label>
                                            <select class="form-control" id="limite_pesquisa">
                                                <option value="10">10 Anúncios</option>
                                                <option value="20">20 Anúncios</option>
                                                <option value="50">50 Anúncios</option>
                                                <option value="100">100 Anúncios</option>
                                            </select>
                                        </div>
                                        <div class="col-2 text-center">
                                            <label class="form-label">Ordenação</label>
                                            <select class="form-control" id="ordenacao_pesquisa">
                                                <option value="QUANTIDADE_VENDAS">Quantidade Vendas</option>
                                            </select>
                                        </div>
                                    </div>
                                    <br/>
                                    <div class="row">
                                        <div class="col-2 push-10">
                                            <button class="btn btn-secondary" onclick="pesquisar_anuncio();"><i class="fa-solid fa-search"></i> Pesquisar</button>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-striped table-border-bottom-0 mb-0" id="tabela_anuncios">
                                            <thead>
                                                <tr>
                                                    <th class="minw-200px">SKU</th>
                                                    <th class="minw-100px">MLB</th>
                                                    <th class="minw-200px">TÍTULO</th>
                                                    <th class="minw-100px">ESTOQUE</th>
                                                    <th class="minw-100px">QTD. VENDA</th>
                                                    <th class="minw-100px">VALOR</th>
                                                    <th class="minw-100px">ENVIO</th>
                                                    <th class="minw-100ox">STATUS</th>
                                                    <th class="text-end">AÇÃO</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-center" colspan="10">SELECIONE UM FILTRO E CLIQUE EM PESQUISAR!</td>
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
        window.onload = async () => {
            await pesquisar_anuncio();
        }
    </script>
    <?php
    require_once 'includes/footer.php';
});
?>