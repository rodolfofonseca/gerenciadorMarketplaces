/**
 * Função responsável por pesquisar todos os anuncios cadastrados no banco de dados
 */
async function pesquisar_anuncio(){
    barra_progresso('Carregando anúncios');

    let json = {};
    
    adicionar(json, 'codigo_empresa', CODIGO_EMPRESA);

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

            let foto = sistema.base64_para_foto(anuncio.foto_anuncio.foto_anuncio, anuncio.mlb_anuncio+'.jpg');
            img.src = URL.createObjectURL(foto);

            div_nome_sku.classList.add('ms-2');
            div_nome_sku.classList.add('me-auto');
            div_nome_sku.textContent = anuncio.sku_anuncio;

            div_avatar.appendChild(img);
            div.appendChild(div_avatar);
            div.appendChild(div_nome_sku);

            linha.appendChild(sistema.gerar_td(['text-start'], div, 'append'));


            console.log(anuncio);

            tabela.appendChild(linha);
            atualizar_barra_progresso(index, tamanho_retorno, document.querySelector('#barra_progresso'), document.querySelector('#texto_progresso'));
            index++;
            setTimeout(processar_item, 1);
        }

        processar_item();
    });
}