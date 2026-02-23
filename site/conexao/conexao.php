<?php
class Conexao {
    private $host = 'localhost';
    private $dbname = 'expotify';
    private $user = 'root';
    private $pass = '';

    public function conectar() {
        try {
            $conexao = new PDO(
                dsn: "mysql:host=$this->host;dbname=$this->dbname;charset=utf8",
                username: $this->user,
                password: $this->pass
            );
            $conexao->setAttribute(attribute: PDO::ATTR_ERRMODE, value: PDO::ERRMODE_EXCEPTION);
            return $conexao;
        } catch (PDOException $e) {
            error_log(message: $e->getMessage());
            echo "Erro ao conectar com o banco de dados.";
        }
    }
}
?>