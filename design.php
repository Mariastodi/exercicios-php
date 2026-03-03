<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Crud - Tarefas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Tarefas</h2>
        <p class="instrucao">Dica: Clique no texto ou no botão Editar!</p>

        <form method="POST" action="index.php" class="form-group">
    <input type="text" name="tarefa" placeholder="O que precisa ser feito?" required autofocus>
    <button type="submit" name="adicionar" class="btn-add">Add</button>
</form>

        <ul>
            <?php foreach ($_SESSION['tarefas'] as $index => $item): ?>
                <li>
                    <span id="tarefa-<?= $index ?>" 
                          class="texto-tarefa" 
                          contenteditable="true" 
                          onblur="salvarNoServidor(<?= $index ?>, this.innerText)"
                          onkeydown="if(event.keyCode==13){this.blur(); return false;}">
                        <?= htmlspecialchars($item) ?>
                    </span>
                    
                    <div class="actions">
                        <a href="javascript:void(0)" class="edit" onclick="focarEdicao(<?= $index ?>)">Editar</a>
                        <a href="index.php?delete=<?= $index ?>" class="delete" onclick="return confirm('Excluir?')">Excluir</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>

        <?php if(!empty($_SESSION['tarefas'])): ?>
            <form method="POST" action="index.php">
                <button type="submit" name="limpar" class="btn-limpar" style="width: 100%; margin-top: 15px; background: #666; color: white; border: none; padding: 10px; border-radius: 6px; cursor: pointer;">Limpar Tudo</button>
            </form>
        <?php endif; ?>
    </div>

    <script src="script.js"></script>
</body>
</html>