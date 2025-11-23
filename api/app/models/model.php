<?php
class Model {
    protected $db;

    public function __construct() {
        $dsn = 'mysql:host=localhost;dbname=catalogo_peliculas_db;charset=utf8';
        $user = 'root';
        $pass = '';
        try {
            $this->db = new PDO($dsn, $user, $pass);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode(['error' => 'DB connection failed', 'detail' => $e->getMessage()]);
            exit;
        }
    }
}