<?php
require_once 'Model.php';

class MovieModel extends Model {
    public function getMovieById($id) {
        $query = $this->db->prepare('SELECT p.*, g.nombre AS genero_nombre
                                     FROM peliculas p
                                     LEFT JOIN generos g ON p.genero_id = g.id
                                     WHERE p.id = ?');
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_OBJ);
    }

    public function addMovie($titulo, $director, $anio, $descripcion, $duracion, $genero_id, $imagen = null) {
        $query = $this->db->prepare('INSERT INTO peliculas (titulo, director, año, descripcion, duracion, genero_id, imagen)
                                     VALUES (?, ?, ?, ?, ?, ?, ?)');
        $query->execute([$titulo, $director, $anio, $descripcion, $duracion, $genero_id, $imagen]);
        return $this->db->lastInsertId();
    }

    public function filterMovies($campo, $valor) {
        $sql = "SELECT p.*, g.nombre AS genero_nombre
                FROM peliculas p
                LEFT JOIN generos g ON p.genero_id = g.id
                WHERE p.$campo LIKE ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(["%$valor%"]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

   public function getAllMovies($orderBy = null, $dir = 'ASC', $page = null, $limit = null) {

        $allowedFields = ['id', 'titulo', 'director', 'año', 'duracion', 'genero_id'];

        if ($orderBy && !in_array($orderBy, $allowedFields)) {
            return [];
        }

        $sql = "SELECT p.*, g.nombre AS genero_nombre 
                FROM peliculas p 
                LEFT JOIN generos g ON p.genero_id = g.id";

        if ($orderBy) {
            $dir = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';
            $sql .= " ORDER BY p.$orderBy $dir";
        }

        if ($page !== null && $limit !== null) {
            $offset = ($page - 1) * $limit;
            $sql .= " LIMIT $limit OFFSET $offset";
        }

        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
}
    public function updateMovie($id, $titulo, $director, $anio, $descripcion, $duracion, $genero_id) {
        $query = $this->db->prepare('UPDATE peliculas 
                                    SET titulo=?, director=?, año=?, descripcion=?, duracion=?, genero_id=?
                                    WHERE id=?');
        return $query->execute([$titulo, $director, $anio, $descripcion, $duracion, $genero_id, $id]);
    }


}