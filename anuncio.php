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

    $filtro = (array) ['filtro' => (array) [], 'ordenacao' => (array) [['data_cadastro', 'DESC']], 'limite'=> 0];
    $filtro_montando = (array) [];
    $retorno = (array) [];

    $codigo_empresa = (int) (isset($_REQUEST['codigo_empresa']) ? (int) intval($_REQUEST['codigo_empresa'], 10):0);

    if($codigo_empresa != 0){
        array_push($filtro_montando, ['codigo_empresa', '==', $codigo_empresa]);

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