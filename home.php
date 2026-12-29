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
    <h1>HOME</h1>
    <a href="index.php">voltar</a>

    <?php 
        var_dump($_SESSION['usuario']['autenticado']);
    ?>
</body>
</html>