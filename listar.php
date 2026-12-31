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
    <title>Listar usuarios</title>
</head>
<body>

    <form action="listar.php" method="POST">
        <input type="text" name="nome" placeholder="digite algo">
        <button type="submit" name="pesquisa">Buscar</button>
    </form>

<?php 

class Pesquisa{
    private mysqli $conexao;

    public function __construct(mysqli $conexao){
        $this->conexao = $conexao;
    }

    public function Pesquisa(string $busca){
        $sql = "SELECT * FROM usuarios WHERE (? = '' OR nome LIKE ? OR email LIKE ?)";

        $busca_sql = "%$busca%";
        $stmt = mysqli_prepare($this->conexao, $sql);

        if($stmt === false){
            throw new Exception("Erro ao preparar a consulta SQL!");
        }

        if(!mysqli_stmt_bind_param($stmt, "sss", $busca_sql, $busca_sql, $busca_sql)){
            throw new Exception("Erro ao vincular os parâmetros!");
        }

        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);

        return $resultado;
    }
    
}

try{
    $pesquisa = new Pesquisa($conexao);

    if(isset($_POST['pesquisa'])){
        $busca = $_POST['nome'] ?? '';
        $resultado = $pesquisa->Pesquisa($busca);
    }else{
        $busca = '';
        $resultado = $pesquisa->Pesquisa($busca);
    }

    $linhas = mysqli_num_rows($resultado);

    for($i = 0; $i < $linhas; $i++){
        $amz = mysqli_fetch_array($resultado);

        echo $amz['nome'];
        echo "<br>";
        echo $amz['email'];
        echo "<br>";
        if($_SESSION['usuario']['gerenciar_user'] ?? ''){
            echo "<h1>GERENCIAR</h1>";
        echo "<br>";
        }
    }

}catch(Exception $e){
    echo $e->getMessage();

}

?>

</body>
</html>