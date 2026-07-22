<?php
require_once 'classes/bancoDeDados.php';
require_once 'Interface.php';
require_once 'Empresa.php';

class Usuario implements ModelInterface{
    private int $codigo_usuario;
    private int $codigo_empresa;
    private string $nome_usuario;
    private string $email_usuario;
    private string $funcao_usuario;
    private string $senha_usuario;
    private bool $status_usuario;
    private string $avatar_usuario;
    private array $opcao = ['cost' => 8];

    public function tabela(){
        return (string) 'usuario';
    }

    public function colocar_dados($dados){
        if(array_key_exists('codigo_usuario', $dados) == true){
            if($dados['codigo_usuario'] != 0){
                $this->codigo_usuario = (int) intval($dados['codigo_usuario'], 10);
            }else{
                $this->codigo_usuario = (int) 0;
            }
        }else{
            $this->codigo_usuario = (int) 0;
        }

        $this->codigo_empresa = (int) (isset($dados['codigo_empresa']) ? (int) intval($dados['codigo_empresa'], 10):0);
        $this->nome_usuario = (string) (isset($dados['nome_usuario']) ? (string) strtoupper($dados['nome_usuario']):'');
        
        if(array_key_exists('email_usuario', $dados) == true){
            $email = (string) $dados['email_usuario'];
            $email = (string) filter_var($email, FILTER_SANITIZE_EMAIL);

            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->email_usuario = (string) $email;
            }
        }

        $this->senha_usuario = (string) (isset($dados['senha_usuario']) ? (string) password_hash($dados['senha_usuario'], PASSWORD_DEFAULT, $this->opcao) : password_hash('', PASSWORD_DEFAULT, $this->opcao));

        $this->funcao_usuario = (string) (isset($dados['funcao_usuario']) ? (string) $dados['funcao_usuario']:'');
        $this->status_usuario = (bool) (isset($dados['funcao_usuario']) ? (bool) filter_var($dados['status_usuario'], FILTER_VALIDATE_BOOLEAN):true);
        $this->avatar_usuario = (string) (isset($dados['avatar_usuario']) ? (string) $dados['avatar_usuario']:'img/avatar-default.png');
    }

    public function salvar_dados($dados){

    }

    public function pesquisar($filtro){
        return (array) model_one((string) $this->tabela(), (array) $filtro['filtro']);
    }

    public function pesquisar_todos($filtro){
        return (array) model_all((string) $this->tabela(), (array) $filtro['filtro'], (array) $filtro['ordenacao'], (int) $filtro['limite']);
    }

    public function montar_array(){
        $dados = (array) [];
    
        if($this->codigo_empresa != 0){
            $dados['codigo_empresa'] = (int) $this->codigo_empresa;
        }

        if($this->nome_usuario != ''){
            $dados['nome_usuario'] = (string) $this->nome_usuario;
        }

        if($this->email_usuario != ''){
            $dados['email_usuario'] = (string) $this->email_usuario;
        }

        if($this->funcao_usuario != ''){
            $dados['funcao_usuario'] = (string) $this->funcao_usuario;
        }

        if($this->avatar_usuario != ''){
            $dados['avatar_usuario'] = (string) $this->avatar_usuario;
        }

        $dados['status_usuario'] = (bool) $this->status_usuario;
        $dados['senha_usuario'] = (string) $this->senha_usuario;

        return (array) $dados;
    }

    /**
     * Função responsável por fazer o cadastro da empresa e do usuário juntos, para quando é um novo cadastro no sistema.
     * @param mixed $dados
     * @return bool
     */
    public function cadastro_usuario_completo($dados){
        $this->colocar_dados($dados);

        $this->funcao_usuario = (string) 'ADMINISTRADOR MASTER';

        $retorno_empresa = (array) model_insert((string) 'empresa', ['nome_empresa' => null, 'cnpj_empresa' => null], false, 'codigo_empresa');

        if(empty($retorno_empresa) == false){
            $this->codigo_empresa = (int) intval($retorno_empresa['retorno']['id'], 10);
        }

        // return (array) ['id' => $this->codigo_empresa, 'dados' => $retorno_empresa];

        if($this->codigo_empresa != 0){
            $retorno_usuario = (array) model_insert((string) $this->tabela(), (array) $this->montar_array(), false, 'codigo_usuario');

            return (bool) true;
        }else{
            return (bool) false;
        }
    }

    /**
     * Função responsável por fazer o login no sistema
     * @param mixed $dados
     * @return array
     */
    public function login_sistema($dados){
        $this->colocar_dados($dados);

        $retorno_usuario = (array) $this->pesquisar((array) ['filtro' => ['where' => [['email_usuario', '==', $this->email_usuario]]]]);

        if(empty($retorno_usuario) == false){
            $retorno_senha = (bool) password_verify($dados['senha_usuario'], $retorno_usuario['senha_usuario']);

            // $retorno_senha = true;
            //CORRIGIR O LOGIN DEPOIS

            if($retorno_senha == true){
                $objeto_empresa = new Empresa();
                $retorno_empresa = (array) $objeto_empresa->pesquisar((array) ['filtro' => (array) ['where' => [['codigo_empresa', '==' ,$retorno_usuario['codigo_empresa']]]]]);

                if(empty($retorno_empresa) == false){
                    return (array) ['usuario' => (array) $retorno_usuario, 'empresa' => (array) $retorno_empresa, 'status' => (bool) true];
                }else{
                    return (array) ['status' => (bool) false];
                }
            }else{
                return (array) ['status' => (bool) false];
            }
        }else{
            return (array) ['status' => (bool) false];
        }
    }
}
?>