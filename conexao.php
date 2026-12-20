
<?php

class Conexao {

    private mysqli $conexao;

    public function __construct() {

        require_once __DIR__ . '/vendor/autoload.php';

        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->safeLoad();

        $this->conexao = new mysqli(
            $_ENV["DATABASE_URL"],
            $_ENV["DATABASE_USER"],
            $_ENV["DATABASE_PASSWORD"],
            $_ENV["DATABASE_NAME"]
        );

        if($this->conexao->connect_error){
            die("Falha na conexão: " . $this->conexao->connect_error);
        }
    }

    public function getConexao(): mysqli {
        return $this->conexao;
    }
}
