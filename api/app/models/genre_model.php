<?php
require_once 'Model.php';

class GenreModel extends Model {
    public function getAllGenres() {
        $stmt = $this->db->query('SELECT * FROM generos ORDER BY nombre');
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getGenreById($id) {
        $stmt = $this->db->prepare('SELECT * FROM generos WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
}