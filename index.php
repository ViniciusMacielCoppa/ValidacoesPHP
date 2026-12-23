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
    <input type="text" name="email" autocomplete="new-password"> 
    <?php 
        if(isset($_SESSION['erro email'])){
            echo htmlspecialchars($_SESSION['erro email']);
            unset($_SESSION['erro email']);
        }
    ?>
    <br>
    <input type="password" name="senha" autocomplete="new-password">
    <?php 
        if(isset($_SESSION['erro senha'])){
            echo htmlspecialchars($_SESSION['erro senha']);
            unset($_SESSION['erro senha']);
        }
    ?>
    <br>
    <select name="status">
        <option value="Funcionario">Funcionario</option>
        <option value="Administrador" selected>Administrador</option>
    </select>
    <br>
    <button type="submit" name="send">Entrar</button>
    <?php 
        if(isset($_SESSION['erro dados'])){
            echo htmlspecialchars($_SESSION['erro dados']);
            unset($_SESSION['erro dados']);
        }
    ?>
</form>


</form>
</body>
</html>