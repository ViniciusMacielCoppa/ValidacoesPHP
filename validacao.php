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

    class ErroEmail extends Exception{};
    class ErroSenha extends Exception{};
    class ErroLogin extends Exception{};

    // Essa classe valida o email e senha, se tudo estiver no padrão sugerido, retorna true
    class ValidacaoDados {

        public function ValidaEmail(string $email): bool {
            if(empty(trim($email))){
                error_log("Ocorreu um erro: email vazio" . PHP_EOL,3,__DIR__ . '/logs/meus_erros.log');
                throw new ErroEmail("Email vazio!");
            }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                error_log("Ocorreu um erro: email não é valido" . PHP_EOL,3,__DIR__ . '/logs/meus_erros.log');
                throw new ErroEmail("Email não é valido.");
            }
            return true;
        }

        public function ValidaSenha(string $senha): bool {
            if(empty($senha)){
                error_log("Ocorreu um erro: senha vazia" . PHP_EOL,3,__DIR__ . '/logs/meus_erros.log');
                throw new ErroSenha("Senha vazia!",2);
            }elseif(strlen($senha) < 8){
                error_log("Ocorreu um erro: Senha precisa conter mais de 7 caracteres" . PHP_EOL,3,__DIR__ . '/logs/meus_erros.log');
                throw new ErroSenha("Senha precisa conter mais de 7 caracteres!");
            }elseif(!preg_match('/[!@#$%^&*()\-_=+\[\]{};:,.<>?\/\\\\|~`]/', $senha)){
                error_log("Ocorreu um erro: A senha precisa conter pelo menos um caractere especial" . PHP_EOL,3,__DIR__ . '/logs/meus_erros.log');
                throw new ErroSenha("A senha precisa conter pelo menos um caractere especial!");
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
                error_log("Ocorreu um erro: Email ou Senha não coincidem" . PHP_EOL,3,__DIR__ . '/logs/meus_erros.log');
                throw new ErroLogin("Email ou Senha não coincidem!");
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

    }catch(ErroEmail $e){
        $_SESSION['erro email'] = $e->getMessage();
    }catch(ErroSenha $e){
        $_SESSION['erro senha'] = $e->getMessage();
    }catch(ErroLogin $e){
        $_SESSION['erro dados'] = $e->getMessage();
    }

    header('location: index.php');
    exit();
}