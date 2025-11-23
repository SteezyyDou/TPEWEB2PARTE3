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
        $movies = $this->model->getAllMovies();
        $this->view->response($movies, 200);
    }
}