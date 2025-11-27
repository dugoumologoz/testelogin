<?php
    require_once __DIR__ ."/../utils/Conexao.php";
    require_once __DIR__ ."/../models/setor.php";
    class SetorDAO extends Conexao{
        public function __construct(){}

        public function criarSetor(Setor $setor)
        {
            try{
                $sql = "INSERT INTO setor (nome_setor) VALUES (:nome_setor)";
                $stmt = $conn->prepare($sql);
                $stmt->bindValue(":nome_setor", $setor->getNomeSetor(), PDO::PARAM_STR);
                $response = $stmt->execute();
                echo("reposta da rsposta do comando do banco de dados: $response");
            } catch(PDOException $e) {
                echo("Erro na execução da query SetorDAO CriarSetor". $e->getMessage());
                $response = false;
        } finally {
            return $response;

        }
    }
}

?>