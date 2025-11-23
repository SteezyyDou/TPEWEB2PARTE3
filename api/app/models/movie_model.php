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

    public function getAllMovies($orderBy = null, $dir = 'ASC') {
        $allowed = ['id','titulo','año','duracion'];
        $sql = "SELECT p.*, g.nombre AS genero_nombre FROM peliculas p LEFT JOIN generos g ON p.genero_id = g.id";
        if ($orderBy && in_array($orderBy, $allowed)) {
            $dir = strtoupper($dir) === 'DESC' ? 'DESC' : 'ASC';
            $sql .= " ORDER BY p.$orderBy $dir";
        }
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}