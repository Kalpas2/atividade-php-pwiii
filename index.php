<?php 

session_start(); 
require_once 'Usuario.php';

$usuarios = Usuario::listarTodos();

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuários</title>
</head>
<body>
    <h1>Lista de Usuários</h1>

        <?php          
            if (empty($usuarios)) {
                echo "<p><strong>Alerta:</strong> Não há registros cadastros!</p>";
                echo '<p><a href="form.php">Clique aqui para incluir um novo nome</a></p>';
            } else {
                echo "<ul>";
                foreach ($usuarios as $usuario) {
                    echo "<li>" . $usuario->getNome() . "</li>";
                }
                echo "</ul>";

                echo '<p><a href="form.php">Cadastrar um novo nome</a></p>';
            }
        ?>    
</body>
</html>
