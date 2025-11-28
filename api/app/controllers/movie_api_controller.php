<?php
require_once 'app/models/movie_model.php';
require_once 'app/views/api_view.php';

class MovieAPIController {
    private $model;
    private $view;

    public function __construct() {
        $this->model = new MovieModel();
        $this->view = new APIView();
    }

    public function getMovie($id) {
        if (!is_numeric($id)) {
            $this->view->response(['error' => 'ID inválido'], 400);
        }
        $movie = $this->model->getMovieById((int)$id);
        if ($movie) {
            $this->view->response($movie, 200);
        } else {
            $this->view->response(['error' => 'Película no encontrada'], 404);
        }
    }

   


    public function addMovie() {
        $body = json_decode(file_get_contents('php://input'));
        if (!$body) {
            $this->view->response(['error' => 'JSON inválido o vacío'], 400);
        }

        $required = ['titulo', 'director'];
        foreach ($required as $f) {
            if (empty($body->$f)) $this->view->response(['error' => "Falta campo: $f"], 400);
        }

        $anio = $body->año ?? null;
        $duracion = $body->duracion ?? null;
        $genero_id = $body->genero_id ?? null;
        $imagen = $body->imagen ?? null;

        $id = $this->model->addMovie($body->titulo, $body->director, $anio, $body->descripcion ?? null, $duracion, $genero_id, $imagen);
        $this->view->response(['message' => 'Película creada', 'id' => $id], 201);
    }

    public function filterMovies($campo, $valor) {
        $allowed = ['titulo','director','año','genero_id'];
        if (!in_array($campo, $allowed)) {
            $this->view->response(['error' => 'Campo inválido para filtrado'], 400);
        }
        $movies = $this->model->filterMovies($campo, $valor);
        $this->view->response($movies, 200);
    }

    public function getAllMovies() {
        $sort = $_GET['sort'] ?? null;
        $order = $_GET['order'] ?? 'ASC';

        $page = isset($_GET['page']) ? (int)$_GET['page'] : null;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : null;
        
        if ($limit !== null && $limit <= 0) {
            return $this->view->response(['error' => 'limit debe ser mayor a 0'], 400);
        }

        $movies = $this->model->getAllMovies($sort, $order, $page, $limit);
        $this->view->response($movies, 200);
    }
    public function editMovie($id) {
        if (!is_numeric($id)) {
            return $this->view->response(['error' => 'ID inválido'], 400);
        }

        $movie = $this->model->getMovieById($id);
        if (!$movie) {
            return $this->view->response(['error' => 'Película no encontrada'], 404);
        }

        $body = json_decode(file_get_contents("php://input"));

        if (!$body) {
            return $this->view->response(['error' => 'JSON inválido'], 400);
        }

        $titulo = $body->titulo ?? $movie->titulo;
        $director = $body->director ?? $movie->director;
        $anio = $body->año ?? $movie->año;
        $descripcion = $body->descripcion ?? $movie->descripcion;
        $duracion = $body->duracion ?? $movie->duracion;
        $genero_id = $body->genero_id ?? $movie->genero_id;

        $this->model->updateMovie($id, $titulo, $director, $anio, $descripcion, $duracion, $genero_id);

        return $this->view->response(['message' => 'Película actualizada'], 200);
}

}
