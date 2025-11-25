<?php
    abstract class Conexao {
        protected string $server = "127.0.0.1";
        protected string $dbname = "loginn";
        protected string $user = "root";
        protected string $password = "";
        protected string $port = "3306";
        protected PDO $conexao;

        public function __construct () {
            try { 
                $this->conexao = new PDO(
                    "mysql:host=" . $this->server . ";dbname=" . $this->dbname . ";port=" . $this->port, 
                    $this->user, 
                    $this->password
                );
                $this->conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                

            } catch (PDOException $e) {
                echo "Erro ao conectar com o banco de dados: " . $e->getMessage();
            }
        }

        public function fecharConexao(): void {}
    }
?>