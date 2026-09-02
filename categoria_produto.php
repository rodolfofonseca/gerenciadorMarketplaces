<?php
require_once 'classes/bancoDeDados.php';
require_once 'modelos/CategoriaProduto.php';

/**
 * Rota responsável por salvar os dados da categoria do produto
 */
router_add('salvar_dados_categoria_produto', function () {
    $objeto_categoria_produto = new CategoriaProduto();

    echo json_encode(['status' => (bool) $objeto_categoria_produto->salvar_dados($_REQUEST)], JSON_UNESCAPED_UNICODE);
});

/**
 * Rota responsável por pesquisar todas as categorias do produto
 */
router_add('pesquisar_todas_categoria_produtos', function () {
    $objeto_categoria_produto = new CategoriaProduto();
    $retorno = (array) [];
    $filtro_montando = (array) [];

    $codigo_empresa = (int) (isset($_REQUEST['codigo_empresa']) ? (int) intval($_REQUEST['codigo_empresa'], 10) : 0);
    $status_categoria = (bool) (isset($_REQUEST['status_categoria']) ? (bool) filter_var($_REQUEST['status_categoria'], FILTER_VALIDATE_BOOLEAN):true);

    array_push($filtro_montando, ['status_categoria_produto', '==', (bool) $status_categoria]);

    if ($codigo_empresa != 0) {
        array_push($filtro_montando, ['codigo_empresa', '==', (int) $codigo_empresa]);

        $filtro = (array) ['filtro' => (array) ['where' => (array) $filtro_montando], 'ordenacao' => (array) [['descricao_categoria_produto', 'ASC']], 'limite' => (int) 0];

        $retorno = (array) $objeto_categoria_produto->pesquisar_todos($filtro);
    }

    echo json_encode((array) ['dados' => (array) $retorno], JSON_UNESCAPED_UNICODE);
});

/**
 * Rota responsável por apresentar a listagem das categorias do produto
 */
router_add('listar_categoria_produtos', function () {
    require_once 'includes/head.php';
    ?>
    <script>
        const CODIGO_EMPRESA = "<?php echo CODIGO_EMPRESA; ?>";
        /**
         * Função responsável por salvar os dados da categoria do produto
         */
        function salvar_dados_categoria_produto() {
            let json = {};

            let descricao_categoria = document.querySelector('#descricao_categoria_cadastro');
            let div_descricao_categoria = document.querySelector('#div_descricao_categoria_produto');

            if (descricao_categoria.value == '') {
                div_descricao_categoria.classList.add('mostra');
                descricao_categoria.classList.add('is-invalid');
                alerta_campo_vazio('DESCRIÇÃO');
                return;
            } else {
                div_descricao_categoria.classList.remove('mostra');
                div_descricao_categoria.classList.add('esconde');
                descricao_categoria.classList.remove('is-invalid');

                adicionar(json, 'descricao_categoria_produto', descricao_categoria.value);
                adicionar(json, 'codigo_empresa', CODIGO_EMPRESA);

                sistema.request.post('/salvar_dados_categoria_produto', json, function (retorno) {
                    validar_retorno(retorno, '/listar_categoria_produtos');
                });
            }
        }

        /**
         * Função responsável por editar os dados do produto
         */
        function salvar_dados_categoria_produto_edicao(){
            let json = {};

            adicionar(json, 'codigo_categoria_produto', document.querySelector('#codigo_categoria_produto_edicao').value);
            adicionar(json, 'status_categoria_produto', document.querySelector('#status_categoria_produto_edicao').value);

            let descricao_categoria = document.querySelector('#descricao_categoria_edicao');
            let div_descricao_categoria = document.querySelector('#div_descricao_categoria_produto_edicao');

            if (descricao_categoria.value == '') {
                div_descricao_categoria.classList.add('mostra');
                descricao_categoria.classList.add('is-invalid');
                alerta_campo_vazio('DESCRIÇÃO');
                return;
            } else {
                div_descricao_categoria.classList.remove('mostra');
                div_descricao_categoria.classList.add('esconde');
                descricao_categoria.classList.remove('is-invalid');

                adicionar(json, 'descricao_categoria_produto', descricao_categoria.value);

                sistema.request.post('/salvar_dados_categoria_produto', json, function (retorno) {
                    validar_retorno(retorno, '/listar_categoria_produtos');
                });
            }
        }

        function pesquisar_categoria() {
            barra_progresso('Carregando categorias...');

            let json = {};
            adicionar(json, 'codigo_empresa', CODIGO_EMPRESA);

            sistema.request.post('/pesquisar_todas_categoria_produtos', json, function (retorno) {
                let categorias = retorno.dados;
                let tamanho_retorno = categorias.length;
                let tabela = document.querySelector('#tabela_categoria_produtos tbody');
                let index = 0;

                tabela = sistema.remover_linha_tabela(tabela);

                if (tamanho_retorno == 0) {
                    let linha = document.createElement('tr');
                    linha.appendChild(sistema.gerar_td(['text-center'], 'NENHUM CATEGORIA ENCONTRADA COM OS FILTROS PASSADOS!', 'inner', true, 4));
                    tabela.appendChild(linha);
                    Swal.fire({ icon: 'warning', title: 'Nenhuma categoria encontrada' });
                    return;
                }

                function processar_item() {
                    if (index >= tamanho_retorno) {
                        Swal.close();
                        return;
                    }

                    let categoria = categorias[index];
                    let linha = document.createElement('tr');

                    linha.appendChild(sistema.gerar_td(['text-start'], categoria.descricao_categoria_produto));
                    linha.appendChild(sistema.gerar_td(['text-start'], sistema.retornar_data(categoria.data_cadastro)));

                    let span = document.createElement('span');
                    span.classList.add('badge');

                    if (categoria.status_categoria_produto == true) {
                        span.classList.add('bg-success-subtle');
                        span.classList.add('text-success');
                        span.textContent = 'ATIVO';
                    } else {
                        span.classList.add('bg-danger-subtle');
                        span.classList.add('text-danger');
                        span.textContent = 'INATIVO';
                    }

                    linha.appendChild(sistema.gerar_td(['text-start'], span, 'append'));

                    let div = document.createElement('div');

                    div.classList.add('btn-group');
                    div.classList.add('float-end');

                    div.appendChild(gerar_botao_acao());

                    let ul = document.createElement('ul');

                    ul.classList.add('dropdown-menu');
                    ul.classList.add('dropdown-menu-end');

                    let li = document.createElement('li');

                    let a = document.createElement('a');
                    a.classList.add('dropdown-item');
                    a.textContent = 'Editar';
                    a.style.cursor = 'pointer';
                    a.setAttribute('data-bs-toggle', 'modal');
                    a.setAttribute('data-bs-target', '#editar_categoria');

                    a.addEventListener('click', () => {
                        colocar_dados_editar_categoria(categoria);
                    });

                    li.appendChild(a);
                    ul.appendChild(li);
                    div.appendChild(ul);
                    linha.appendChild(sistema.gerar_td(['text-start'], div, 'append'));

                    tabela.appendChild(linha);

                    atualizar_barra_progresso(index, tamanho_retorno, document.querySelector('#barra_progresso'), document.querySelector('#texto_progresso'));
                    index++;
                    setTimeout(processar_item, 1);
                }

                processar_item();
            });
        }

        /**
         * Função responsável por colocar os dados da categoria quando eu clico no botão editar
         */
        function colocar_dados_editar_categoria(categoria) {
            document.querySelector('#descricao_categoria_edicao').value = categoria.descricao_categoria_produto;
            document.querySelector('#codigo_categoria_produto_edicao').value = categoria.codigo_categoria_produto;
            let status_categoria = 'false';

            if(categoria.status_categoria_produto == true){
                status_categoria == 'true';
            }

            document.querySelector('#status_categoria_produto_edicao').value = status_categoria;
        }
    </script>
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
                        <li class="breadcrumb-item active" aria-current="page">Categoria</li>
                    </ol>
                </nav>
            </div>
            <div class="row">
                <div class="col-xxl-12 col-lg-12">
                    <div class="row">
                        <div class="col-lg-12 col-sm-12">
                            <div class="card overflow-hidden">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="card-title mb-0">Categorias</h6>

                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                                        <i class="fi fi-rr-plus"></i> Cadastro
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-border-bottom-0 mb-0"
                                            id="tabela_categoria_produtos">
                                            <thead>
                                                <tr>
                                                    <th class="minw-600px">Nome Categoria</th>
                                                    <th class="minw-100px">Data Cadastro</th>
                                                    <th class="minw-100px">Status</th>
                                                    <th class="text-end">Ação</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td colspan="4" class="text-center">NENHUMA CATEGORIA ENCONTRADA COM OS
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

    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Cadastro de Categorias</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12 mb-12">
                            <label class="form-label">Descrição Categoria</label>
                            <input type="text" class="form-control" placeholder="Descrição Categoria"
                                id="descricao_categoria_cadastro">
                            <div class="invalid-feedback" id="div_descricao_categoria_produto">Descrição é um campo
                                obrigatório.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light waves-effect waves-light"
                        data-bs-dismiss="modal">Fechar</button>
                    <button type="button" class="btn btn-primary waves-effect waves-light"
                        onclick="salvar_dados_categoria_produto();">Salvar</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editar_categoria" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Editar Cadastro de Categorias</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12 mb-12">
                            <input type="hidden" id="codigo_categoria_produto_edicao">
                            <label class="form-label">Descrição Categoria</label>
                            <input type="text" class="form-control" placeholder="Descrição Categoria"
                                id="descricao_categoria_edicao">
                            <div class="invalid-feedback" id="div_descricao_categoria_produto_edicao">Descrição é um campo
                                obrigatório.</div>
                        </div>
                        <div class="col-lg-12 mb-12">
                            <label class="form-label">Status Categoria</label>
                            <select class="form-control" id="status_categoria_produto_edicao">
                                <option value="false">INATIVO</option>
                                <option value="true">ATIVO</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light waves-effect waves-light"
                        data-bs-dismiss="modal">Fechar</button>
                    <button type="button" class="btn btn-primary waves-effect waves-light"
                        onclick="salvar_dados_categoria_produto_edicao();">Salvar</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        window.onload = () => {
            pesquisar_categoria();
        }
    </script>
    <?php
    require_once 'includes/footer.php';
});
?>