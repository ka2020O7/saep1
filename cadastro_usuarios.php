<?php
// Habilitar exibição de erros
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Incluir arquivo de conexão com o banco de dados
require_once 'database.php';

// Verificar se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ensure API responses are pure JSON: don't output PHP notices/deprecated warnings
    ini_set('display_errors', 0);
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE & ~E_WARNING);
    header('Content-Type: application/json');
    
    try {
        // Recebe os dados do POST
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Erro ao decodificar JSON: " . json_last_error_msg());
        }

        if (!isset($data['nome']) || !isset($data['email'])) {
            throw new Exception('Nome e email são obrigatórios');
        }

    // Sanitizar nome sem usar FILTER_SANITIZE_STRING (deprecated)
    $nome = isset($data['nome']) ? trim(strip_tags($data['nome'])) : '';
    $nome = htmlspecialchars($nome, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $email = filter_var($data['email'], FILTER_SANITIZE_EMAIL);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Email inválido');
        }

        if (!isset($pdo)) {
            throw new Exception("Conexão com o banco de dados não estabelecida");
        }

        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, data_cadastro) VALUES (?, ?, NOW())");
        if (!$stmt) {
            throw new Exception("Erro ao preparar a query");
        }

        $result = $stmt->execute([$nome, $email]);
        if (!$result) {
            throw new Exception("Erro ao executar a query");
        }

        echo json_encode([
            'status' => 'success',
            'message' => 'Usuário cadastrado com sucesso!'
        ]);

    } catch (PDOException $e) {
        error_log("Erro PDO: " . $e->getMessage());
        if ($e->getCode() == 23000) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Este email já está cadastrado'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Erro ao cadastrar usuário: ' . $e->getMessage()
            ]);
        }
    } catch (Exception $e) {
        error_log("Erro geral: " . $e->getMessage());
        echo json_encode([
            'status' => 'error',
            'message' => 'Erro interno: ' . $e->getMessage()
        ]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuários</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Cadastro de Usuários</h1>
        <form id="formCadastroUsuario">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <button type="submit">Cadastrar</button>
            </div>
        </form>
        <p id="mensagem" class="mensagem"></p>
    </div>
    <script src="scripts.js"></script>
</body>
</html>