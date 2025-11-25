<?php
    require_once __DIR__ . "/../repositories/UsuarioDAO.php";
    require_once __DIR__ ."/../models/Usuario.php";
    class UsuarioController{
        private UsuarioDAO $dao;
        public function __construct(){
            $this->dao = new UsuarioDAO();
        }
 
        public function criarUsuario(string $metodo) {
            if($metodo == "POST"){
                $usuario = new Usuario(
                    htmlspecialchars($_POST["nome"]),
                    htmlspecialchars($_POST["email"]),
                    htmlspecialchars($_POST["senha"]),
                    htmlspecialchars($_POST["data_Nascimento"])
                );
                
            }

            $response = $this->dao->criarUsuarioDAO($usuario);
            return $response;
        }

}
?>