function mensagem(tipo, codigo) {
    if (tipo == false) {
        this.Swal.fire({ title: "FALHA NA OPERAÇÃO!", text: texto_mensagem_erro(codigo), icon: "error" });
    } else {
        Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        }).fire({
            icon: "success",
            title: texto_mensagem_sucesso(codigo)
        });
    }
}

/**
 * Função responsável por retornar as mensagens de erro do sistema para o usuário
 * @param {int} codigo 
 * @returns 
 */
function texto_mensagem_erro(codigo) {
    if (codigo == 1) {
        return 'Não foi possível retornar os dados, tente mais tarde ou consulte um administrador do sistema!';
    } else if(codigo == 2){
        return 'A quantidade de produtos deve ser maior que 1';
    }else {
        return '';
    }
}

/**
 * Função responsável por retornar as mensagens de sucesso do sistema
 * @param {int} codigo 
 * @returns 
 */
function texto_mensagem_sucesso(codigo) {
    if (codigo == 1) {
        return 'Operação realizada com sucesso!';
    } else {
        return '';
    }
}