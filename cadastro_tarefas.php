<?php
// cadastro_tarefas.php
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Tarefas</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Cadastro de Tarefas</h1>
    <form id="formCadastroTarefa">
        <label for="descricao">Descrição:</label>
        <input type="text" id="descricao" name="descricao" required>
        <label for="setor">Setor:</label>
        <input type="text" id="setor" name="setor" required>
        <label for="usuario">Usuário:</label>
        <select id="usuario" name="usuario" required>
            <!-- Opções devem ser carregadas dinamicamente -->
        </select>
        <label for="prioridade">Prioridade:</label>
        <select id="prioridade" name="prioridade" required>
            <option value="baixa">Baixa</option>
            <option value="media">Média</option>
            <option value="alta">Alta</option>
        </select>
        <button type="submit">Cadastrar</button>
    </form>
    <p id="mensagem"></p>
    <script src="scripts.js"></script>
</body>
</html>