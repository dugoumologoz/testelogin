<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Crie um usuario</h1>
    <form action="./responseUsuarioCriado.php" method="POST">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" required>
        <br>
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required>
        <br>
        <label for="senha">Senha:</label>
        <input type="password" name="senha" id="senha" required>
        <br>
        <label for="data_Nascimento">Data de Nascimento:</label>
        <input type="date" name="data_Nascimento" id="data_Nascimento" required>
        <br>
        <button type="submit">Cadastrar</button>
    </form>
    <a href="../index.php">Pagina Inicial</a>
</body>
</html>