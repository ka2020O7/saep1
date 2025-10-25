<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'saep';
    private $username = 'root';
    private $password = 'root';
    private $conn;
    private static $instance = null;

    private function __construct() {
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
                ]
            );
        } catch(PDOException $e) {
            die("Erro na conexão: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }

    // Prevenir clonagem do objeto
    private function __clone() {}

    // Prevenir deserialização do objeto
    public function __wakeup() {
        throw new Exception("Não é possível deserializar um singleton.");
    }
}

// Criar conexão global para uso em outros arquivos
try {
    $pdo = Database::getInstance()->getConnection();
    if (!$pdo) {
        throw new Exception("Falha ao obter conexão com o banco de dados");
    }
} catch (Exception $e) {
    error_log("Erro de conexão: " . $e->getMessage());
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}

// Habilitar exibição de erros para debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>