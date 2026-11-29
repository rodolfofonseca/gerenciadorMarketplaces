/**
 * Função responsável por redirecionar para a tela de cadastro de platafomorma
 * @param {*} tipo_plataforma 
 * @param {*} codigo_plataforma 
 */
function cadastrar_plataforma(tipo_plataforma, codigo_plataforma){
    window.location.href = sistema.url('/cadastro_plataforma', {'tipo_plataforma':tipo_plataforma, 'codigo_plataforma':codigo_plataforma});
}

/**
 * Função responsável por retornar a página anterior
 */
function retornar() {
    voltar('listar_plataformas');
}

/**
 * Função responsável por pesquisa as plataformas da empresa
 */
async function pesquisar_plataforma() {
    barra_progresso('Carregando lojas...');

    let json = {};

    adicionar(json, 'codigo_empresa', CODIGO_EMPRESA);

    sistema.request.post('/pesquisar_plataformas', json, (retorno) => {
        let plataformas = retorno.dados;
        let tamanho_retorno = plataformas.length;
        let index = 0;
        let tabela = document.querySelector('#tabela_plataformas tbody');

        console.log(plataformas);

        tabela = sistema.remover_linha_tabela(tabela);

        if(tamanho_retorno == 0){
            let linha = document.createElement('tr');
            linha.appendChild(sistema.gerar_td(['text-center'], 'NENHUMA PLATAFORMA ENCONTRADA!', 'inner', true, 20));
            Swal.fire({icon:'warning', title:'Nenhuma plataforma encontrada!'});
            return;
        }

        function processar_item(){
            if(index >= tamanho_retorno){
                Swal.close();
                return;
            }

            let plataforma = plataformas[index];
            let linha = document.createElement('tr');

            if(plataforma.nome_plataforma === null && plataforma.cnpj_plataforma === null){
                linha.appendChild(sistema.gerar_td(['text-center'], 'PLATAFORMA CADASTRADA, AGUARDE ENQUANTO TERMINAMOS DE VALIDAR', 'inner', true, 20));
            }else{
                linha.appendChild(sistema.gerar_td(['text-center'], plataforma.nome_plataforma, 'inner'));
                linha.appendChild(sistema.gerar_td(['text-center'], plataforma.cnpj_plataforma, 'inner'));
            }

            tabela.appendChild(linha);
            atualizar_barra_progresso(index, tamanho_retorno, document.querySelector('#barra_progresso'), document.querySelector('#texto_progresso'));
            index++;
            setTimeout(processar_item, 1);

        }

        processar_item();
    });
}