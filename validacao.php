<?php 

    session_start();

    if(isset($_POST['send'])){
        $nome = trim($_POST['nome']);
        $senha = trim($_POST['senha']);

        try{

            if(empty($nome)){
                throw new Exception("Nome vazio!",1);
            }elseif(mb_strlen($nome) < 5){
                throw new Exception("Nome precisa ter no minimo 5 caracteres!",2);
            }elseif(mb_strlen($nome) > 20){
                throw new Exception("Nome não pode ter mais de 20 caracters! Ao momento ele tem ".mb_strlen($nome)." caracteres.",3);
            }elseif(empty($senha)){
                throw new Exception("Senha vazia!",4);
            }elseif(mb_strlen($senha) < 6){
                throw new Exception("Senha precisa ter no minimo 6 caracteres!",5);
            }elseif(mb_strlen($senha) > 20){
                throw new Exception("Senha não pode ter mais de 20 caracteres! Ao momento ele tem ".mb_strlen($senha)." caracteres.",6);
            }

            header("location: home.php");  

        }catch(Exception $erro){
            if($erro -> getCode() < 4){
                $_SESSION['erro_nome'] = $erro -> getMessage();
            }else{
                $_SESSION['erro_senha'] = $erro -> getmessage();
            }
            header("location: index.php");
        }

    }else{
        header("location: index.php");
    }









?>