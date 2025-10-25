<?php
require_once 'database.php';

try {
    $stmt = $pdo->query("SELECT 1");
    echo "Conexão com o banco de dados estabelecida com sucesso!";
} catch (Exception $e) {
    echo "Erro ao conectar: " . $e->getMessage();
}
?>