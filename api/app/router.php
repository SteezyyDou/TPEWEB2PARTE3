<?php
require_once 'controllers/movie_api_controller.php';

$action = $_GET['action'] ?? '';
$params = explode('/', $action);

$controller = new MovieAPIController();

switch ($params[0]) {
    case 'movie':
        if (!empty($params[1])) {
            $controller->getMovie((int)$params[1]);
        } else {
            $controller->getAllMovies();
        }
        break;
    case 'movieAdd':
        $controller->addMovie();
        break;
    case 'moviesFilter':
        if (!empty($params[1]) && isset($params[2])) {
            $controller->filterMovies($params[1], $params[2]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Parámetros incompletos para el filtrado']);
        }
        break;
    case 'movieEdit':
        if (!empty($params[1])) {
            $controller->editMovie((int)$params[1]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Falta ID en movieEdit']);
        }
        break;
    default:
        header('Content-Type: application/json');
        echo json_encode(['message' => 'API Movies - endpoints: movie/{id}, movieAdd, moviesFilter/{campo}/{valor}']);
        break;
}