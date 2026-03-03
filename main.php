<?php
session_start();

if (!isset($_SESSION['tarefas'])) {
    $_SESSION['tarefas'] = [];
}

if (isset($_POST['adicionar'])) {
    $tarefa = trim($_POST['tarefa']);
    if ($tarefa != "") {
        $_SESSION['tarefas'][] = $tarefa;
    }
    header("Location: index.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if (isset($_SESSION['tarefas'][$id])) {
        unset($_SESSION['tarefas'][$id]);
    }
    $_SESSION['tarefas'] = array_values($_SESSION['tarefas']);
    header("Location: index.php");
    exit;
}

if (isset($_POST['limpar'])) {
    $_SESSION['tarefas'] = []; 
    header("Location: index.php"); 
    exit;
}

if (isset($_POST['acao']) && $_POST['acao'] == 'atualizar_rapido') {
    $id = $_POST['id'];
    $novoTexto = trim($_POST['texto']);
    if ($novoTexto !== "" && isset($_SESSION['tarefas'][$id])) {
        $_SESSION['tarefas'][$id] = $novoTexto;
        echo "sucesso";
    }
    exit;
}
?>