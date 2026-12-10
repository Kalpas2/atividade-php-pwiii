<?php

class Usuario {

    private $nome;

    public function __construct($nome = null) {
        if ($nome) {
            $this->setNome($nome);
        }
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $nomeLimpo = trim($nome);
        if (!empty($nomeLimpo)) {
            $this->nome = $nomeLimpo;
        }
    }

    public static function listarTodos() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuarios'])) {
            $_SESSION['usuarios'] = array();
        }

        $listaUsuarios = array();

        foreach ($_SESSION['usuarios'] as $dados) {
            $usuarioObj = new Usuario();
            $usuarioObj->setNome($dados['nome']);
            $listaUsuarios[] = $usuarioObj;
        }

        return $listaUsuarios;
    }

    public static function cadastrar($nome) {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $novoUsuario = new Usuario($nome);

        if ($novoUsuario->getNome()) {
            $_SESSION['usuarios'][] = array('nome' => $novoUsuario->getNome());
        }
    }
}
?>