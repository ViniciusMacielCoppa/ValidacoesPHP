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
    <br>
    <input type="password" name="senha">
    <br>
    <select name="status">
        <option value="Ceo">CEO</option>
        <option value="Jornalista" selected>JORNALISTA</option>
        <option value="Staff">STAFF</option>
    </select>
    <br>
    <button type="submit" name="send">Entrar</button>
</form>

</form>
</body>
</html>