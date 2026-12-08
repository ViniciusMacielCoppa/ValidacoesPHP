<?php 
    session_start();
    unset($_SESSION['erro_nome']);
    unset($_SESSION['erro_senha']);

    if(isset($_POST['send'])){
        $nome = trim($_POST['nome'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $campo = "";

        try{
            $campo = "nome";    

            if(empty($nome)){
                throw new Exception("Nome vazio!",1);
            }elseif(mb_strlen($nome) < 5){
                throw new Exception("Nome precisa ter no minimo 5 caracteres!",2);
            }elseif(mb_strlen($nome) > 20){
                throw new Exception("Nome não pode ter mais de 20 caracters! Ao momento ele tem ".mb_strlen($nome)." caracteres.",3);
            }

            $campo = "senha";
            
            if(empty($senha)){
                throw new Exception("Senha vazia!",4);
            }elseif(mb_strlen($senha) < 6){
                throw new Exception("Senha precisa ter no minimo 6 caracteres!",5);
            }elseif(mb_strlen($senha) > 20){
                throw new Exception("Senha não pode ter mais de 20 caracteres! Ao momento ele tem ".mb_strlen($senha)." caracteres.",6);
            }

            header("location: home.php");
            exit();

        }catch(Exception $erro){
            if($campo == "nome"){
                $_SESSION['erro_nome'] = $erro -> getMessage();
            }elseif($campo == "senha"){
                $_SESSION['erro_senha'] = $erro -> getMessage();
            }
            header("location: index.php");
            exit();
        }

    }else{
        header("location: index.php");
        exit();
    }
?>