<?php 

session_start();

require_once 'conexao.php';
$banco = new Conexao();
$conexao = $banco->getConexao();

if(isset($_POST['send'])){

    $user_email = trim($_POST['email'] ?? '');
    $user_password = $_POST['senha'] ?? '';
    $user_role = $_POST['status'];

    $start_email = "teste@gmail.com";
    $start_password = password_hash("teste123.", PASSWORD_DEFAULT);

    // Essa classe valida o email e senha, se tudo estiver no padrão sugerido, retorna true
    class ValidacaoDados {

        public function ValidaEmail(string $email): bool {
            if(empty(trim($email))){
                throw new Exception("Email vazio!",1);
            }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                throw new Exception("Email não é valido.",1);
            }
            return true;
        }

        public function ValidaSenha(string $senha): bool {
            if(empty($senha)){
                throw new Exception("Senha vazia!",2);
            }elseif(strlen($senha) < 8){
                throw new Exception("Senha precisa conter mais de 7 caracteres!",2);
            }elseif(!preg_match('/[!@#$%^&*()\-_=+\[\]{};:,.<>?\/\\\\|~`]/', $senha)){
                throw new Exception("A senha precisa conter pelo menos um caractere especial!",2);
            }
            return true;
        }
    }

    // Essa classe é responsavel por criar a session com info do usuario, e nela é instanciado a classe Validacao
    // e passado os parametros senha e email para validar. Após validar e retornar true, o codigo continua e seguidamente ele verifica
    // se o email e senhas coincidem, se sim, ele instancia o redirecionamento.
    class Login {

        public function Logar(string $email, string $senha, string $status, string $email_padrao, string $senha_padrao, ValidacaoDados $validacao): void{
            $validacao->ValidaEmail($email);
            $validacao->ValidaSenha($senha);

            if($email != $email_padrao || !password_verify($senha, $senha_padrao)){
                throw new Exception("Email ou Senha não coincidem!",3);
            }

            $_SESSION['usuario'] = [
                'autenticado' => true,
                'email' => $email,
                'status' => $status
            ];

            $redir = new Redirecionamento();
            $redir->Header($status);
        }
    }

    // Após validado, criado session e chamar o metodo Header, ele pega o parametro do status do usuario e redireciona para
    // a pagina de cada cargo
    class Redirecionamento {

        public function Header(string $status): void {
            if($status == 'Administrador'){
                header("location: home.php");
                exit();
            }
            header("location: teste.php");
                exit();
        }
    }

    try{

        $validacao = new ValidacaoDados();
        $logar = new Login();

        $logar->Logar($user_email, $user_password, $user_role, $start_email, $start_password, $validacao);

    }catch(Exception $e){

        // Compara os códigos e cria a session referente ao erro para poder mostrar no index
        if($e->getCode()==1){
            $_SESSION['erro email'] = $e->getMessage();
        }elseif($e->getCode()==2){        
            $_SESSION['erro senha'] = $e->getMessage();
        }elseif($e->getCode() == 3){
            $_SESSION['erro dados'] = $e->getMessage();
        }
        header('location: index.php');
        exit();
    }
}