<?php 

session_start();

if(isset($_POST['send'])){

    $user_email = trim($_POST['email'] ?? '');
    $user_password = $_POST['senha'] ?? '';
    $user_role = $_POST['status'];

    $start_email = "teste@gmail.com";
    $start_password = "teste123.";


    class Validacao {
        public function ValidaEmail(string $email): bool {
            if(empty(trim($email))){
                throw new Exception("Email vazio!");
            }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                throw new Exception("Email não é valido.");
            }
            return true;
        }

        public function ValidaSenha(string $senha): bool {
            if(empty($senha)){
                throw new Exception("Senha vazia!");
            }elseif(strlen($senha) < 8){
                throw new Exception("Senha precisa conter mais de 7 caracteres!");
            }elseif(!preg_match('/[!@#$%^&*()\-_=+\[\]{};:,.<>?\/\\\\|~`]/', $senha)){
                throw new Exception("A senha precisa conter pelo menos um caractere especial!");
            }
            return true;
        }
    }

    class Login {

        public function Logar(string $email, string $senha, string $status, string $email_padrao, string $senha_padrao): void{
            $validar = new Validacao();
            $validar->ValidaEmail($email);
            $validar->ValidaSenha($senha);

            if($email != $email_padrao || $senha != $senha_padrao){
                throw new Exception("Email ou Senha não coincidem!");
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

    class Redirecionamento {
        public function Header(string $status): void {
            if($status == 'Ceo' || $status == 'Staff'){
                header("location: home.php");
                exit();
            }
            header("location: teste.php");
                exit();
        }
    }

    try{
        $logar = new Login();
        $logar->Logar($user_email, $user_password, $user_role, $start_email, $start_password);
    }catch(Exception $e){
        echo $e->getMessage();
    }
}














