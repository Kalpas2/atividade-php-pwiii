<?php
    require_once 'Usuario.php';

    if (isset($_POST['nome'])) {
        Usuario::cadastrar($_POST['nome']);
    }

    header("Location: index.php");
    exit;
?>