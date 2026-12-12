<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form action="validacao.php" method="POST">
    <input type="text" name="email">
    <?php 
        if(isset($_SESSION['erro_nome'])){
            echo $_SESSION['erro_nome'];
            unset($_SESSION['erro_nome']);
        }
    ?>
    <br>
    <input type="password" name="senha">
    <?php 
        if(isset($_SESSION['erro_senha'])){
            echo $_SESSION['erro_senha'];
            unset($_SESSION['erro_senha']);
        }
    ?>
    <br>
    <button type="submit" name="send">Entrar</button>
</form>

</form>
</body>
</html>