<?php 

session_start();
class EmailInvalidException extends Exception{}
class PasswordInvalidException extends Exception{}

if(isset($_POST['send'])){

    $user_email = trim($_POST['email'] ?? '');
    $user_password = $_POST['senha'] ?? '';
    $user_role = $_POST['status'];

    $start_email = "teste@gmail.com";
    $start_password = "teste123.";

    class Validacao {

        public function ValidaTudo($email, $senha){
            if(empty($email)){
                throw new EmailInvalidException("Email Vazio!");
            }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                throw new EmailInvalidException("Email não é valido");
            }elseif(empty($senha)){
                throw new PasswordInvalidException("Senha vazia!");
            }elseif(strlen($senha) < 8){
                throw new PasswordInvalidException("Senha precisa conter mais de 7 caracteres!");
            }elseif(!preg_match('/[!@#$%^&*()\-_=+\[\]{};:,.<>?\/\\\\|~`]/', $senha)){
                throw new PasswordInvalidException("A senha precisa conter pelo menos um caractere especial!");
            }
        }
    }

    class Redir {
        public function Redirecionamento($status){
            if($status == 'Ceo' || $status == 'Staff'){
                header("location: home.php");
                exit();
            }
            header("location: teste.php");
                exit();
        }
    }

    class Login {
        public function Logar($email, $senha, $user_role, $start_email, $start_password) {
            $validacao = new Validacao();
            $validacao->ValidaTudo($email, $senha);

            if($start_email != $email OR $start_password != $senha){
                throw new Exception("Email ou Senha não coincidem!");
            }

            $_SESSION['usuario'] = [
                'autenticado' => true,
                'email' => $email,
                'status' => $user_role
            ];

            $redir = new Redir();
            $redir->Redirecionamento($user_role);
        }

    }

    try{
        $logar = new Login();
        $logar->Logar($user_email, $user_password, $user_role, $start_email, $start_password);
    
    }catch(EmailInvalidException $erro){
        echo $erro->getMessage();
    }catch(PasswordInvalidException $erro){
        echo $erro->getMessage();
    }catch(Exception $erro){
        echo $erro->getMessage();
    }
}















