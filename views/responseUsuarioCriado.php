<?php
    require_once __DIR__ . "/../controllers/UsuarioController.php";
    $controller = new UsuarioController();
    
    $response = $controller->criarUsuario($_SERVER["REQUEST_METHOD"]);
    if($response) {
        echo("
        
        <h5>Usuario criado com sucesso!</h5>
        <a href='../index.php'>Página inicial</a> <br>
        <a href='./criarUsuario.php'>Criar outro usuario</a>
    ");
    } 
    
    else
        
        
        {
        echo("
        <h5>Erro ao criar usuario. Tente novamente.</h5>
        <a href='../index.php'>Página inicial</a> <br>
        <a href='./criarUsuario.php'>Cria Outro Usuário</a>
        ");
        }
?>