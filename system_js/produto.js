/**
* Função responsável por abrir o formulário para o cadastro de produtos
*/
function cadastrar_produto(tipo_produto, codigo_produto) {
    window.location.href = sistema.url('/cadastro_produtos', { 'tipo_produto': tipo_produto, 'codigo_produto': codigo_produto });
}

/**
 * Função responsável por pesquisar os produtos cadastrados no banco de dados
 */
async function pesquisar_produto() {
    barra_progresso('Carregando produtos...');

    let json = {};

    adicionar(json, 'codigo_empresa', CODIGO_EMPRESA);

    sistema.request.post('/pesquisar_produtos', json, function (retorno) {
        let produtos = retorno.dados;
        let tamanho_retorno = produtos.length;
        let index = 0;
        let tabela = document.querySelector('#tabela_produtos tbody');

        tabela = sistema.remover_linha_tabela(tabela);

        if (tamanho_retorno == 0) {
            let linha = document.createElement('tr');
            linha.appendChild(sistema.gerar_td(['text-center'], 'NENHUM PRODUTO ENCONTRADO COM O FILTRO PASSADO!', 'inner', true, 10));
            tabela.appendChild(linha);
            Swal.fire({ icon: 'warning', title: 'Nenhum produto encontrado!' });
            return;
        }

        function processar_item() {
            if (index >= tamanho_retorno) {
                Swal.close();
                return;
            }

            let produto = produtos[index];
            let linha = document.createElement('tr');

            let div = document.createElement('div');
            let div_avatar = document.createElement('div');
            let div_nome_sku = document.createElement('div');
            let img = document.createElement('img');

            div.classList.add('d-flex');
            div.classList.add('align-items-center');
            div.classList.add('mw-175px');

            div_avatar.classList.add('avatar');
            div_avatar.classList.add('avatar-xxs');
            div_avatar.classList.add('rounded-circle');

            img.src = produto.foto_produto;

            div_nome_sku.classList.add('ms-2');
            div_nome_sku.classList.add('me-auto');
            div_nome_sku.textContent = produto.sku_produto;

            div_avatar.appendChild(img);
            div.appendChild(div_avatar);
            div.appendChild(div_nome_sku);

            linha.appendChild(sistema.gerar_td(['text-start'], div, 'append'));
            linha.appendChild(sistema.gerar_td(['text-start'], produto.nome_produto));
            linha.appendChild(sistema.gerar_td(['text-start'], produto.descricao_categoria_produto));

            if (produto.valor_compra < produto.valor_venda) {
                linha.appendChild(sistema.gerar_td(['text-start', 'valor-credito'], 'R$: ' + sistema.number_format(produto.valor_compra, 2, ',')));
                linha.appendChild(sistema.gerar_td(['text-start', 'valor-credito'], 'R$: ' + sistema.number_format(produto.valor_venda, 2, ',')));
            } else if (produto.valor_compra == produto.valor_venda) {
                linha.appendChild(sistema.gerar_td(['text-start', 'valor-warning'], 'R$: ' + sistema.number_format(produto.valor_compra, 2, ',')));
                linha.appendChild(sistema.gerar_td(['text-start', 'valor-warning'], 'R$: ' + sistema.number_format(produto.valor_venda, 2, ',')));
            } else {
                linha.appendChild(sistema.gerar_td(['text-start', 'valor-debito'], 'R$: ' + sistema.number_format(produto.valor_compra, 2, ',')));
                linha.appendChild(sistema.gerar_td(['text-start', 'valor-debito'], 'R$: ' + sistema.number_format(produto.valor_venda, 2, ',')));
            }


            linha.appendChild(sistema.gerar_td(['text-start'], sistema.retornar_data(produto.data_cadastro)));
            linha.appendChild(sistema.gerar_td(['text-start'], sistema.retornar_data(produto.data_atualizacao)));

            let span_tipo_produto = document.createElement('span');
            span_tipo_produto.classList.add('badge');

            let tipo_produto = '';

            if (produto.tipo_produto == true) {
                span_tipo_produto.textContent = 'SIMPLES';
                span_tipo_produto.classList.add('bg-success-subtle');
                span_tipo_produto.classList.add('text-success');
                tipo_produto = 'simples';
            } else {
                span_tipo_produto.textContent = 'COMPOSTO';
                span_tipo_produto.classList.add('bg-primary-subtle');
                span_tipo_produto.classList.add('text-primary');
                tipo_produto = 'composto';
            }

            linha.appendChild(sistema.gerar_td(['text-center'], span_tipo_produto, 'append'));

            let span = document.createElement('span');
            span.classList.add('badge');

            if (produto.status_produto == true) {
                span.classList.add('bg-success-subtle');
                span.classList.add('text-success');
                span.textContent = 'ATIVO';
            } else {
                span.classList.add('bg-danger-subtle');
                span.classList.add('text-danger');
                span.textContent = 'INATIVO';
            }

            linha.appendChild(sistema.gerar_td(['text-center'], span, 'append'));

            let div_botao = document.createElement('div');

            div_botao.classList.add('btn-group');
            div_botao.classList.add('float-end');

            div_botao.appendChild(gerar_botao_acao());

            let ul = document.createElement('ul');

            ul.classList.add('dropdown-menu');
            ul.classList.add('dropdown-menu-end');

            let li = document.createElement('li');

            let i_editar = document.createElement('i');
            i_editar.classList.add('fa-solid');
            i_editar.classList.add('fa-pen-to-square');

            let a = document.createElement('a');
            a.classList.add('dropdown-item');

            a.appendChild(i_editar);

            a.textContent = 'Editar';
            a.style.cursor = 'pointer';

            a.addEventListener('click', () => {
                cadastrar_produto(tipo_produto, produto.codigo_produto);
            });

            let a_inativar = document.createElement('a');
            a_inativar.classList.add('dropdown-item');
            a_inativar.style.cursor = 'pointer';

            let i_inativar = document.createElement('i');
            i_inativar.classList.add('fa-solid');

            if (produto.status_produto == true) {
                i_inativar.classList.add('fa-ban');
                a_inativar.appendChild(i_inativar);
                a_inativar.textContent = 'Inativar';
            } else {
                i_inativar.classList.add('fa-check');
                a_inativar.appendChild(i_inativar);
                a_inativar.textContent = 'Ativar';
            }

            a_inativar.addEventListener('click', () => {
                alterar_status_produto(produto.codigo_produto, produto.status_produto);
            });

            li.appendChild(a);
            li.appendChild(a_inativar);

            ul.appendChild(li);
            div_botao.appendChild(ul);
            linha.appendChild(sistema.gerar_td(['text-start'], div_botao, 'append'));


            tabela.appendChild(linha);
            atualizar_barra_progresso(index, tamanho_retorno, document.querySelector('#barra_progresso'), document.querySelector('#texto_progresso'));
            index++;
            setTimeout(processar_item, 1);
        }

        processar_item();
    });
}

/**
* Função responsável por pesquisar as categorias do produto e colocar a informção no campo correspondente.
*/
async function pesquisar_categoria_produto() {
    let json = {};

    adicionar(json, 'codigo_empresa', CODIGO_EMPRESA);
    adicionar(json, 'status_categoria', true);

    sistema.request.post('/pesquisar_todas_categoria_produtos', json, function (retorno) {
        let categorias = retorno.dados;
        let tamanho_retorno = categorias.length;

        if (tamanho_retorno > 0) {
            let select = document.querySelector('#categoria_produto');

            sistema.each(categorias, (index, categoria) => {
                select.appendChild(sistema.gerar_option(categoria.codigo_categoria_produto, categoria.descricao_categoria_produto));

            })
        }
    });
}

/**
 * Função responsável por salvar os daados no campo correspondente
 */
function salvar_dados() {
    let json = {};

    if (TIPO_PRODUTO == 'simples') {
        adicionar(json, 'tipo_produto', 1);
    }

    if (CODIGO_PRODUTO != '') {
        adicionar(json, 'codigo_produto', CODIGO_PRODUTO);
    }

    adicionar(json, 'valor_compra', document.querySelector('#valor_compra').value);
    adicionar(json, 'valor_venda', document.querySelector('#valor_venda').value);
    adicionar(json, 'descricao_produto', document.querySelector('#descricao_produto').value);
    adicionar(json, 'codigo_empresa', CODIGO_EMPRESA);
    adicionar(json, 'status_produto', document.querySelector('#status_produto').value);

    let sku_produto = document.querySelector('#sku_produto');
    let div_sku_produto = document.querySelector('#div_sku_produto');

    if (sku_produto.value == '') {
        div_sku_produto.classList.add('mostra');
        sku_produto.classList.add('is-isvalid');
        alerta_campo_vazio('SKU PRODUTO');
        return;
    } else {
        div_sku_produto.classList.remove('mostra');
        div_sku_produto.classList.add('esconde');
        sku_produto.classList.remove('is-invalid');

        adicionar(json, 'sku_produto', sku_produto.value);
    }

    let nome_produto = document.querySelector('#nome_produto');
    let div_nome_produto = document.querySelector('#div_nome_produto');

    if (nome_produto.value == '') {
        div_nome_produto.classList.add('mostra');
        nome_produto.classList.add('is-invalid');
        alerta_campo_vazio('NOME DO PRODUTO');
        return;
    } else {
        div_nome_produto.classList.remove('mostra');
        div_nome_produto.classList.add('esconde');
        nome_produto.classList.remove('is-invalid');

        adicionar(json, 'nome_produto', nome_produto.value);
    }

    let categoria_produto = document.querySelector('#categoria_produto');
    let div_categoria_produto = document.querySelector('#div_categoria_produto');

    if (categoria_produto.value == '') {
        div_categoria_produto.classList.add('mostra');
        categoria_produto.classList.add('is-invalid');
        alerta_campo_vazio('CATEGORIA DO PRODUTO');
        return;
    } else {
        div_categoria_produto.classList.remove('mostra');
        div_categoria_produto.classList.add('esconde');
        categoria_produto.classList.remove('is-invalid');

        adicionar(json, 'codigo_categoria_produto', categoria_produto.value);
    }

    if (TIPO_PRODUTO == 'composto') {
        let tabela = document.querySelector('#tabela_produtos_composicao tbody');

        if (tabela.rows.length == 0) {
            alerta_campo_vazio('ADICIONE PELO MENOS UM PRODUTO NA COMPOSIÇÃO');
            return;
        }

        let produtos_composicao = [];
        let quantidade_item_composicao = 0;

        sistema.each(tabela.rows, (index, linha) => {
            let sku_produto = linha.cells[0].querySelector('div div.ms-2').textContent;
            let quantidade_item = linha.cells[2].querySelector('input').value;

            produtos_composicao.push({ 'sku_produto': sku_produto, 'quantidade_item': quantidade_item });
            quantidade_item_composicao++;
        });

        if (quantidade_item_composicao == 0 || quantidade_item_composicao == 1) {
            mensagem(false, 2);
            return;
        }

        adicionar(json, 'produtos_composicao', produtos_composicao);
    }

    sistema.request.post('/salvar_dados_produto', json, (retorno) => {
        validar_retorno(retorno, '/listar_produtos', 2);
    });
}

/**
 * Função responsável por limpar os dados do formulário de cadastro
 */
function limpar_dados() {
    document.querySelector('#sku_produto').value = '';
    document.querySelector('#nome_produto').value = '';
    document.querySelector('#descricao_produto').value = '';
    document.querySelector('#valor_compra').value = '';
    document.querySelector('#valor_venda').value = '';
    document.querySelector('#categoria_produto').value = '';
    document.querySelector('#status_produto').value = '1';
}

/**
 * Função responsável por retornar a página anterior
 */
function retornar() {
    voltar('listar_produtos');
}

/**
 * Função responsável por pesquisar o produto para a edição dos dados e colocar as informções nos campos correspondentes
 */
async function pesquisar_dados_produto() {
    sistema.request.post('/pesquisar_produto_codigo', { 'codigo_produto': CODIGO_PRODUTO }, (retorno) => {
        let produto = retorno.dados;
        let tamanho_retorno = produto.length;

        if (tamanho_retorno == 0) {
            mensagem(false, 1);
        }

        document.querySelector('#sku_produto').disabled = true;
        document.querySelector('#sku_produto').value = produto.sku_produto;

        document.querySelector('#nome_produto').value = produto.nome_produto;
        document.querySelector('#descricao_produto').value = produto.descricao_produto;

        if (produto.valor_compra != null) {
            let valor_compra = produto.valor_compra + '';
            document.querySelector('#valor_compra').value = valor_compra.replace('.', ',');
        }

        if (produto.valor_venda != null) {
            let valor_venda = produto.valor_venda + '';
            document.querySelector('#valor_venda').value = valor_venda.replace('.', ',');
        }

        if (produto.status_produto == true) {
            document.querySelector('#status_produto').value = '1';
        } else {
            document.querySelector('#status_produto').value = '0';
        }

        if (produto.hasOwnProperty('composicao')) {
            let produtos = produto.composicao;
            let tamanho_retorno = produtos.length;

            let tabela = document.querySelector("#tabela_produtos_composicao tbody");
            tabela = sistema.remover_linha_tabela(tabela);

            if (tamanho_retorno != 0) {
                sistema.each(produtos, (index, produto_composicao) => {
                    let linha = document.createElement('tr');

                    const id_linha = 'linha_item_composicao_' + QUANTIDADE_ITEM_COMPOSICAO;
                    linha.id = id_linha;

                    let div = document.createElement('div');
                    let div_avatar = document.createElement('div');
                    let div_nome_sku = document.createElement('div');
                    let img = document.createElement('img');

                    div.classList.add('d-flex');
                    div.classList.add('align-items-center');
                    div.classList.add('mw-175px');

                    div_avatar.classList.add('avatar');
                    div_avatar.classList.add('avatar-xxs');
                    div_avatar.classList.add('rounded-circle');

                    img.src = produto_composicao.foto_produto;

                    div_nome_sku.classList.add('ms-2');
                    div_nome_sku.classList.add('me-auto');
                    div_nome_sku.textContent = produto_composicao.sku_produto;

                    div_avatar.appendChild(img);
                    div.appendChild(div_avatar);
                    div.appendChild(div_nome_sku);

                    linha.appendChild(sistema.gerar_td(['text-start'], div, 'append'));
                    linha.appendChild(sistema.gerar_td(['text-start'], produto_composicao.nome_produto));

                    let i = document.createElement('i');
                    i.classList.add('fa-solid');
                    i.classList.add('fa-box');

                    console.log(produto_composicao);

                    linha.appendChild(sistema.gerar_td(['text-center'], produto_composicao.quantidade_item, 'inner'));
                    linha.appendChild(sistema.gerar_td(['text-center'], sistema.gerar_botao('botao_remover_item_composicao_' + QUANTIDADE_ITEM_COMPOSICAO, 'EXCLUIR', ['btn', 'btn-danger'], function remover_item() { excluir_item_composicao(id_linha); }, i), 'append'));

                    tabela.appendChild(linha);
                });
            }
        }

        let categoria_produto = document.querySelector('#categoria_produto');
        categoria_produto.value = produto.codigo_categoria_produto;

        categoria_produto.dispatchEvent(new Event('change', {bubbles:true}));
    });
}

/**
 * Função responsável por pesquisar os produtos para composicao e colcoar e montar a tabela
 */
async function pesquisar_produtos_composicao() {
    let sku_produto = document.querySelector('#sku_produto_adicionar_composicao').value;
    let nome_produto = document.querySelector('#nome_produto_adicionar_composicao').value;

    let dados = { 'codigo_empresa': CODIGO_EMPRESA, 'sku_produto': sku_produto, 'nome_produto': nome_produto, 'status_produto': true, 'tipo_produto': true, 'tipo_pesquisa': 'composicao' };

    sistema.request.post('/pesquisar_produtos', dados, (retorno) => {
        let produtos = retorno.dados;
        let tamanho_retorno = produtos.length;

        let tabela = document.querySelector("#tabela_produtos_sku_simples_composicao tbody");
        tabela = sistema.remover_linha_tabela(tabela);

        if (tamanho_retorno != 0) {
            sistema.each(produtos, (index, produto) => {
                let linha = document.createElement('tr');

                let div = document.createElement('div');
                let div_avatar = document.createElement('div');
                let div_nome_sku = document.createElement('div');
                let img = document.createElement('img');

                div.classList.add('d-flex');
                div.classList.add('align-items-center');
                div.classList.add('mw-175px');

                div_avatar.classList.add('avatar');
                div_avatar.classList.add('avatar-xxs');
                div_avatar.classList.add('rounded-circle');

                img.src = produto.foto_produto;

                div_nome_sku.classList.add('ms-2');
                div_nome_sku.classList.add('me-auto');
                div_nome_sku.textContent = produto.sku_produto;

                div_avatar.appendChild(img);
                div.appendChild(div_avatar);
                div.appendChild(div_nome_sku);

                linha.appendChild(sistema.gerar_td(['text-start'], div, 'append'));
                linha.appendChild(sistema.gerar_td(['text-start'], produto.nome_produto));

                let i = document.createElement('i');
                i.classList.add('fa-solid');
                i.classList.add('fa-box');

                linha.appendChild(sistema.gerar_td(['text-center'], sistema.gerar_botao('botao_adicionar_item_composicao_' + produto.codigo_produto, 'ADICIONAR', ['btn', 'btn-success'], function adicionar_item() { adicionar_item_composicao(produto); }, i), 'append'));

                tabela.appendChild(linha);
            });
        }
    });

}

/**
 * Função responsável por adicionar o item na tabela de composição do produto
 * @param {*} produto 
 */
function adicionar_item_composicao(produto) {
    let tabela = document.querySelector('#tabela_produtos_composicao tbody');

    if (QUANTIDADE_ITEM_COMPOSICAO == 0) {
        tabela = sistema.remover_linha_tabela(tabela);
    }

    QUANTIDADE_ITEM_COMPOSICAO++;

    let linha = document.createElement('tr');
    const id_linha = 'linha_item_composicao_' + QUANTIDADE_ITEM_COMPOSICAO;
    linha.id = id_linha;

    let div = document.createElement('div');
    let div_avatar = document.createElement('div');
    let div_nome_sku = document.createElement('div');
    let img = document.createElement('img');

    div.classList.add('d-flex');
    div.classList.add('align-items-center');
    div.classList.add('mw-175px');

    div_avatar.classList.add('avatar');
    div_avatar.classList.add('avatar-xxs');
    div_avatar.classList.add('rounded-circle');

    img.src = produto.foto_produto;

    div_nome_sku.classList.add('ms-2');
    div_nome_sku.classList.add('me-auto');
    div_nome_sku.textContent = produto.sku_produto;

    div_avatar.appendChild(img);
    div.appendChild(div_avatar);
    div.appendChild(div_nome_sku);

    linha.appendChild(sistema.gerar_td(['text-start'], div, 'append'));
    linha.appendChild(sistema.gerar_td(['text-start'], produto.nome_produto));

    linha.appendChild(sistema.gerar_td(['text-center'], sistema.gerar_input('quantidade_item_composicao_' + QUANTIDADE_ITEM_COMPOSICAO, '1', ['form-control'], 'text', 'codigo'), 'append'));

    let i = document.createElement('i');
    i.classList.add('fa-solid');
    i.classList.add('fa-trash');


    linha.appendChild(sistema.gerar_td(['text-center'], sistema.gerar_botao('botao_remover_item_composicao_' + QUANTIDADE_ITEM_COMPOSICAO, 'EXCLUIR', ['btn', 'btn-danger'], function remover_item() { excluir_item_composicao(id_linha); }, i), 'append'));

    tabela.appendChild(linha);

    let tabela_produtos_composicao = document.querySelector("#tabela_produtos_sku_simples_composicao tbody");
    let linha_vazia = document.createElement('tr');
    tabela_produtos_composicao.replaceChildren();
    linha_vazia.appendChild(sistema.gerar_td(['text-center'], 'CLIQUE EM PESQUISAR PARA PESQUISAR PRODUTOS!', 'inner', true, 3));
    tabela_produtos_composicao.appendChild(linha_vazia);

    $('#adicionar_dados_produto_composicao').modal('hide');
}

/**
 * Função responsável por excluir o item na tabela de composição do produto
 * @param {*} id_linha 
 */
function excluir_item_composicao(id_linha) {
    document.querySelector('#' + id_linha).remove();

    let tabela = document.querySelector("#tabela_produtos_composicao tbody");

    if (tabela.rows.length === 0) {
        let linha = document.createElement('tr');
        QUANTIDADE_ITEM_COMPOSICAO = 0;

        linha.appendChild(sistema.gerar_td(['text-center'], 'NENHUM PRODUTO ADICIONADO NA COMPOSIÇÃO!', 'inner', true, 5));

        tabela.appendChild(linha);
    }
}

/**
 * Função responsável por alteraro status do produto no sistema
 * @param {*} codigo_produto 
 * @param {*} status_produto 
 */
function alterar_status_produto(codigo_produto, status_produto) {
    let novo_status = false;

    if (status_produto == false) {
        novo_status = true;
    }

    sistema.request.post('/alterar_status_produto', { 'codigo_produto': codigo_produto, 'status_produto': novo_status }, (retorno) => {
        validar_retorno(retorno, '/listar_produtos', 2);
    });
}