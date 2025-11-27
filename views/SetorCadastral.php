<?php
    require_once __DIR__ ."/../controllers/SetorController.php";
    $controller = new SetorController();
    $response = $controller->criarSetor();


    if($response) {
     echo("<h4>setor cadastrado com sucesso</h4><br>")
    }else {
        echo("<h4>Setor não foi cadastrado </h4> <br>")
    }
?>