<?php 

session_start();
class EmailInvalidException extends Exception{}
class PasswordInvalidException extends Exception{}

if(isset($_POST['send'])){

    $user_email = trim($_SPOST['email'] ?? '');
    $user_password = $_SPOST['senha'] ?? '';

    $start_email = "teste@gmail.com";
    $start_email = "teste123.";

    class Form {

        public function ValidaEmail($email){
            if(empty($email)){
                throw new EmailInvalidException("Email Vazio!");
            }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                throw new EmailInvalidException("Email não é valido");
            }
        }

        public function ValidarSenha($password){
            if(empty($senha)){
                throw new PasswordInvalidException("Senha vazia!");
            }elseif(strlen($senha) < 8){
                throw new PasswordInvalidException("Senha precisa conter mais de 7 caracteres!");
            }elseif(!preg_match('/[!@#$%^&*()\-_=+\[\]{};:,.<>?\/\\\\|~`]/', $senha)){
                throw new PasswordInvalidException("A senha precisa conter pelo menos um caractere especial!");
            }
        }
    }


    class Login {

        private string $email;
        private string $password;

        public function EntrarLogin($Login_email, $Login_password){
            $validate = new Form();
            $validate->ValidaEmail($Login_email);
            $validate->ValidarSenha($Login_password);


        }
    }

}















