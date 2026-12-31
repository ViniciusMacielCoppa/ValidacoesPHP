<?php 
session_start();

require_once 'conexao.php';
$banco = new Conexao();
$conexao = $banco->getConexao();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cadastrar usuario</title>
</head>
<body>
    

<form action="cadastrar.php" method="POST">
    <input type="text" name="nome" placeholder="nome">
    <input type="text" name="email" placeholder="email">
    <input type="text" name="senha" placeholder="senha">
    <select name="cargo">
        <option value="Funcionario">Funcionario</option>
        <option value="Administrador" selected>Administrador</option>
    </select>
    <button type="submit" name="cadastrar">cadastrar</button>
</form>

<?php 

    class validacao{
        public function ValidaNome(string $nome): void{
            if(empty(trim($nome))){
                throw new Exception("nome vazio");
            }
        }

        public function ValidaEmail(string $email): void{
            if(empty(trim($email))){
                throw new Exception("Email vazio!");
            }elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                throw new Exception("Email não é valido.");
            }
        }

        public function ValidaSenha(string $senha): void {
            if(empty($senha)){
                throw new Exception("Senha vazia!",2);
            }elseif(strlen($senha) < 8){
                throw new Exception("Senha precisa conter mais de 7 caracteres!");
            }elseif(!preg_match('/[!@#$%^&*()\-_=+\[\]{};:,.<>?\/\\\\|~`]/', $senha)){
                throw new Exception("A senha precisa conter pelo menos um caractere especial!");
            }
        }
    }

    class CadastrarUsuario{

        private mysqli $conexao;

        public function __construct(mysqli $conexao) {
            $this->conexao = $conexao;
        }

        public function Cadastrar(string $nome, string $email, string $senha, string $cargo, validacao $validar): bool {

            $validar->ValidaNome($nome);
            $validar->ValidaEmail($email);
            $validar->ValidaSenha($senha);

            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

            $sql = "INSERT INTO usuarios (nome, email, senha, cargo) VALUES (?, ?, ?, ?)";

            $stmt = mysqli_prepare($this->conexao, $sql);

            if($stmt === false){
                throw new Exception("Erro ao preparar a consulta SQL!");
            }

            if(!mysqli_stmt_bind_param($stmt, "ssss", $nome, $email, $senha_hash, $cargo)){
                throw new Exception("Erro ao vincular os parâmetros!");
            }
            $execut = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            return $execut;
        }
    }

    if(isset($_POST['cadastrar'])){
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $senha = $_POST['senha'];
        $cargo = $_POST['cargo'];

        try{
            $cadastrar = new CadastrarUsuario($conexao);
            $validar = new validacao();

            if($cadastrar->Cadastrar($nome, $email, $senha, $cargo, $validar)){
                echo "<script>alert('Usuário Cadastrado');</script>";
            }else{
                echo "<script>alert('Erro ao cadastrar');</script>";
            }

        }catch(Exception $e){
            echo $e->getMessage();
        }
    }else{
        echo "<script>alert('Digite Algo!');</script>";
    }
?>

</body>
</html>