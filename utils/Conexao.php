<?php 
abstract class Conexao {
protected string $server = "127.0.0.1";
protected string $dbname = "loginn";
protected string $username = "root";
protected string $password = "";
protected string $port = "3306";


    public function __construct() {}

    public function fazerConexao(): PDO {
        try {
            $conn = new PDO(
                "mysql:host=$this->server;dbname=$this->dbname;port=$this->port",
            $this->username,
            $this->password
            );
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo("Sucesso da conexao com banco de dados");
        }catch (PDOException $e) {
            echo("problema na conexao com bd". $e->getMessage());
        }finally {
            return $conn;
        }
    }
    public function encerrarConexao() {
        

}   
}


?>