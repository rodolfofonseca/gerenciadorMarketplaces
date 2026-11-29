<?php
require_once 'classes/bancoDeDados.php';
require_once 'modelos/Plataforma.php';

/**
 * Função responsável por montar o filtro de pesquisa da plataforma
 */
router_add('pesquisar_plataformas', function(){
    $codigo_empresa = (int) (isset($_REQUEST['codigo_empresa']) ? (int) intval($_REQUEST['codigo_empresa'], 10):0);
    $retorno_pesquisa = (array) [];
    $filtro_montando = (array) [];

    $objeto_plataforma = new Plataforma();

    if($codigo_empresa != 0){
        array_push($filtro_montando, ['codigo_empresa', '==', (int) $codigo_empresa]);

        $retorno_pesquisa = (array) $objeto_plataforma->pesquisar_todos((array) ['filtro' => (array) ['where' => (array) $filtro_montando]]);
    }
    
    echo json_encode((array) ['dados' => $retorno_pesquisa], JSON_UNESCAPED_UNICODE);
});

/**
 * Função responsável por listar as plataformas cadastrada para a empresa logada no sistema
 */
router_add('listar_plataformas', function () {
    require_once 'includes/head.php';
    ?>
    <script src="system_js/plataforma.js?v=<?php echo fileatime('system_js/plataforma.js') ?>"></script>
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
                        <li class="breadcrumb-item active" aria-current="page">Plataformas</li>
                    </ol>
                </nav>
            </div>
            <div class="row">
                <div class="col-xxl-12 col-lg-12">
                    <div class="row">
                        <div class="col-lg-12 col-sm-12">
                            <div class="card overflow-hidden">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="card-title mb-0">Plataformas</h6>
                                    <div class="btn-group" role="group">
                                        <button type="button"
                                            class="btn btn-primary waves-effect waves-light dropdown-toggle"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            Cadastro
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" onclick="cadastrar_plataforma('ML', '0');"
                                                    style="cursor: pointer;"><i class="fi fi-rr-plus"></i> Mercado Livre</a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" onclick="cadastrar_plataforma('SH', '0');"
                                                    style="cursor: pointer;"><i class="fi fi-rr-plus"></i> Shoppe</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-border-bottom-0 mb-0" id="tabela_plataformas">
                                            <thead>
                                                <tr>
                                                    <th class="minw-200px">Nome</th>
                                                    <th class="minw-100px">CNPJ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-center" colspan="10">NENHUM PLATAFORMA ENCONTRADA COM OS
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
        window.onload = async () => {
            await pesquisar_plataforma();
        }
    </script>
    <?php
    require_once 'includes/footer.php';
});

/**
 * Função responsável por cadastrar a nova plataforma no sistema
 */
router_add('cadastro_plataforma', function(){
    require_once 'includes/head.php';
    $tipo_plataforma = (string) (isset($_REQUEST['tipo_plataforma']) ? (string) $_REQUEST['tipo_plataforma']:'ML');
    $codigo_plataforma = (int) (isset($_REQUEST['codigo_plataforma']) ? (int) intval($_REQUEST['codigo_plataforma'], 10):0);
    ?>
    <script>
        const CODIGO_EMPRESA = <?php echo json_encode(CODIGO_EMPRESA, JSON_UNESCAPED_UNICODE); ?>;
        const TIPO_PLATAFORMA = <?php echo json_encode($tipo_plataforma, JSON_UNESCAPED_UNICODE); ?>;
        const CODIGO_PLATAFORMA = <?php echo json_encode($codigo_plataforma, JSON_UNESCAPED_UNICODE); ?>;
    </script>
    <script src="system_js/plataforma.js?v=<?php echo fileatime('system_js/plataforma.js') ?>"></script>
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
                            <a href="/listar_plataformas">
                                <i class="fi fi-rr-box"></i> Plataformas
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Cadastro Plataformas</li>
                    </ol>
                </nav>
            </div>
            <div class="row">
                <div class="col-xxl-12 col-lg-12">
                    <div class="row">
                        <div class="col-lg-12 col-sm-12">
                            <div class="card overflow-hidden">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="card-title mb-0">Cadastro Plataformas</h6>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-secondary w-100" onclick="retornar();">
                                            <i class="fa-solid fa-arrow-left me-2"></i>
                                            Retornar
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Nome Plataforma</label>
                                            <input type="text" class="form-control text-uppercase" id="nome_plataforma"
                                                maxlength="50" placeholder="NOME DA PLATAFORMA (IGUAL ESTA NA PLATAFORMA)">
                                            <div class="invalid-feedback" id="div_nome_plataforma">Nome da plataforma é um campo
                                                obrigatório.</div>
                                        </div>
                                        <br />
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
        </div>
    </main>
    <?php
    require_once 'includes/footer.php';
});
?>
?>