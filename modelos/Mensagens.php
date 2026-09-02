<?php
class Mensagens{
    /**
     * Função responsável por retornar as mensagens de sucesso no sistema...
     * @param int $id
     * @return string
     */
    public function sucesso($id){
        if($id == 1){
            return (string) 'Operação realizada com sucesso!';
        }else{
            return (string) '';
        }
    }

    /**
     * Função responsável por 
     * @param int $id
     * @return string
     */
    public function erro($id){
        if($id == 1){
            return (string) 'Erro durante o processo de recuperar o ID cadastrado!';
        }else if($id == 2){
            return (string) 'Erro durante o cadastro! Tente mais tarde';
        }else if($id == 3){
            return (string) 'Não foi possível salvar os produtos da composição, tente mais tarde ou consulte um administrador do sistema!';
        }{
            return (string) '';
        }
    }
}
?>