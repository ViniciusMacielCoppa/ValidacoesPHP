<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="css/login.css">
    <title>Autenticação</title>
</head>
<body>

    <main>
        <section>
            <i class="fa-solid fa-lock"></i>
            <h1>Acesse sua conta</h1>
            <p>Entre com seus dados</p>
        </section>
        <form action="validacao.php" method="POST">
            <label class="labelTwin">
                <input type="text" name="email" placeholder="E-mail" autocomplete="new-password">
                <i class="fa-regular fa-envelope"></i>
                <?php 
                    if(isset($_SESSION['erro email'])){
                        echo "<p class='errosession'>".htmlspecialchars($_SESSION['erro email'])."</p>";
                        unset($_SESSION['erro email']);
                    }
                ?>
            </label>
            <label class="labelTwin">
                <input type="password" name="senha" placeholder="Senha" autocomplete="new-password">
                <i class="fa-solid fa-lock"></i>
                <?php 
                    if(isset($_SESSION['erro senha'])){
                        echo "<p class='errosession'>".htmlspecialchars($_SESSION['erro senha'])."</p>";
                        unset($_SESSION['erro senha']);
                    }
                ?>
            </label>
            <label class="labelTwin">
                <select name="status">
                    <option value="Funcionario">Funcionario</option>
                    <option value="Administrador" selected>Administrador</option>
                </select>
                <i class="fa-solid fa-user-group"></i>
                <?php 
                    if(isset($_SESSION['erro dados'])){
                        echo "<p class='errosession'>".htmlspecialchars($_SESSION['erro dados'])."</p>";
                        unset($_SESSION['erro dados']);
                    }
                ?>
            </label>
            <label class="labelbtn">
                <button type="submit" name="send"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logar</button>
            </label>
            <div id="container">
                <p>Seja bem-vindo!</p>
            </div>
        </form>
    </main>


</form>
</body>
</html>