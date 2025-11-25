<?php
    require_once __DIR__ . "/../utils/Conexao.php";
    require_once __DIR__ . "/../models/Usuario.php";
    class UsuarioDAO extends Conexao {
        public function __construct() {
            parent::__construct();
        }
        public function criarUsuarioDAO(Usuario $usuario): bool {
            try {

                $sql = "INSERT INTO usuario(
                nome_usuario,
                email_usuario,
                senha_usuario,
                data_nascimento_usuario
                ) VALUES (
                :nomeUsuario,
                :emailUsuario,  
                :senhaUsuario,
                :datadenascimentoUsuario
                )";
                $statement = $this->conexao->prepare($sql);
                $statement->bindValue(":nomeUsuario", $usuario->getNomeUsuario(), PDO::PARAM_STR);
                $statement->bindValue(":emailUsuario", $usuario->getEmailUsuario(), PDO::PARAM_STR);
                $statement->bindValue(":senhaUsuario", $usuario->getSenhaUsuario(),PDO::PARAM_STR);
                $statement->bindValue(":datadenascimentoUsuario", $usuario->getDataDeNascimentoUsuario(), PDO::PARAM_STR);
                $response = $statement->execute(); 
            } catch (PDOException $e) {
            echo ("UsuarioDAO com problema na execução da query: " . $e->getMessage());
            } finally {
                return $response;
            }
        
        
    } 
        public function fecharConexao(): void {
            $this->conexao = null;
    }
}
?>