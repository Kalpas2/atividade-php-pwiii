<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuários</title>
</head>
<body>
    <h1>Lista de Usuários</h1>
    <ul>
        <?php
            require_once 'Usuario.php';

            if (!empty($_POST['nome'])) {
                $_SESSION['nomes'][] = htmlspecialchars($_POST['nome']);
            }

            foreach ($_SESSION['nomes'] ?? array() as $nome) {
                $novoUsuario = new Usuario($nome);
                $novoUsuario->setName();
            }

            $usuarios = Usuario::listarTodos();

            foreach ($usuarios as $usuario) {
                echo "<li>{$usuario->getNome()}</li>";
            }
        ?>
    </ul>
    <form method="post">
        <input type="text" name="nome">
    </form>
</body>
</html>
