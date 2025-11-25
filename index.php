<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1> Bem vindo ao nosso aplicativo</h1>
    <a href="./views/criarUsuarios.php">Criar Usuário</a>
    <br>
    <br>
    <a href="">listar usuario</a>
    <?php 
        require_once __dir__ . "/utils/Conexao.php";
        class test extends conexao {
            public function __construct() {
                parent::__construct();
            }
            public function verConn() {
                echo(var_dump($this->conexao));
            }
        }
        $teste = new test();
        $teste->verConn();

    ?>
</body>
</html>