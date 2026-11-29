/**
 * Função responsável por pesquisar todos os anuncios cadastrados no banco de dados
 */
async function pesquisar_anuncio(){
    barra_progresso('Carregando anúncios');

    let json = {};
    let mlb_anuncio = document.querySelector('#mlb_anuncio').value;
    let sku_anuncio = document.querySelector('#sku_anuncio').value;
    let status_anuncio = document.querySelector('#status_anuncio').value;
    let limite_pesquisa = document.querySelector('#limite_pesquisa').value;
    let ordenacao_pesquisa = document.querySelector('#ordenacao_pesquisa').value;
    
    adicionar(json, 'codigo_empresa', CODIGO_EMPRESA);
    adicionar(json, 'mlb_anuncio', mlb_anuncio);
    adicionar(json, 'sku_anuncio', sku_anuncio);
    adicionar(json, 'status_anuncio', status_anuncio);
    adicionar(json, 'limite_pesquisa', limite_pesquisa);
    adicionar(json, 'ordenacao_pesquisa', ordenacao_pesquisa);

    sistema.request.post('/pesquisar_anuncios', json, (retorno) => {
        let anuncios = retorno.dados;
        let tamanho_retorno = anuncios.length;
        let index = 0;
        let tabela = document.querySelector('#tabela_anuncios tbody');

        tabela = sistema.remover_linha_tabela(tabela);

        if(tamanho_retorno == 0){
            let linha = document.createElement('tr');
            linha.appendChild(sistema.gerar_td(['text-center'], 'NENHUM ANÚNCIO ENCONTRADO COM O FILTRO PASSADO!', 'inner', true, 10));
            tabela.appendChild(linha);
            Swal.fire({ icon: 'warning', title: 'Nenhum anúncio encontrado!' });
            return;
        }

        function processar_item(){
            if(index >= tamanho_retorno){
                Swal.close();
                return;
            }

            let anuncio = anuncios[index];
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

            let foto = sistema.base64_para_foto(anuncio.foto_anuncio.foto_anuncio, anuncio.sku_anuncio+'.jpg');
            img.src = URL.createObjectURL(foto);

            div_nome_sku.classList.add('ms-2');
            div_nome_sku.classList.add('me-auto');
            div_nome_sku.textContent = anuncio.sku_anuncio;

            div_avatar.appendChild(img);
            div.appendChild(div_avatar);
            div.appendChild(div_nome_sku);

            linha.appendChild(sistema.gerar_td(['text-start'], div, 'append'));

            let link_produto = document.createElement('a');
            link_produto.href = anuncio.link_produto;
            link_produto.target = '_blank';
            link_produto.textContent = anuncio.mlb_anuncio;

            linha.appendChild(sistema.gerar_td(['text-start'], link_produto, 'append'));
            linha.appendChild(sistema.gerar_td(['text-start'], sistema.cortar_string(anuncio.titulo_anuncio, 47), 'inner'));

            if(anuncio.estoque_atual == 0){
                linha.appendChild(sistema.gerar_td(['text-center', 'text-danger', 'text-bold'], anuncio.estoque_atual, 'inner', false, '', anuncio.titulo_anuncio));
            }else{
                linha.appendChild(sistema.gerar_td(['text-center'], anuncio.estoque_atual, 'inner'));
            }

            linha.appendChild(sistema.gerar_td(['text-center'], anuncio.quantidade_venda, 'inner'));
            linha.appendChild(sistema.gerar_td(['text-center'], sistema.number_format(anuncio.preco_venda, 2, ',', '.'), 'inner'));

            let span_envio = document.createElement('span');
            span_envio.classList.add('badge');
            span_envio.classList.add('rounded-pill');

            if(anuncio.forma_envio == 'not_specified'){
                span_envio.classList.add('text-bg-primary');
                span_envio.textContent = 'ENTREGA OFFILINE';
            }else{
                span_envio.classList.add('text-bg-secondary');
                span_envio.textContent = 'MERCADO ENVIOS';
            }

            linha.appendChild(sistema.gerar_td(['text-center'], span_envio, 'append'));

            let span = document.createElement('span');
            
            span.classList.add('badge');
            span.classList.add('rounded-pill');

            if(anuncio.status_anuncio == true){
                span.classList.add('text-bg-success');
                span.textContent = 'ATIVO';
            }else{
                span.classList.add('text-bg-danger');
                span.textContent = 'PAUSADO';
            }
            
            linha.appendChild(sistema.gerar_td(['text-center'], span, 'append'));
            linha.appendChild(sistema.gerar_td(['text-center'], 'Ação', 'inner'));

            tabela.appendChild(linha);
            atualizar_barra_progresso(index, tamanho_retorno, document.querySelector('#barra_progresso'), document.querySelector('#texto_progresso'));
            index++;
            setTimeout(processar_item, 1);
        }

        processar_item();
    });
}