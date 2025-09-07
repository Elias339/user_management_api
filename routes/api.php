<?php
require_once __DIR__ . '/../app/Controllers/UserController.php';
require_once __DIR__ . '/../app/Controllers/UserProfileController.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = explode("/", trim($uri, "/"));
$method = $_SERVER['REQUEST_METHOD'];

// User Routes
if ($uri[0] === "users") {
    $controller = new UserController();
    $id = $uri[1] ?? null;

    switch($method){
        case "GET":
            $id ? $controller->show($id) : $controller->index();
            break;
        case "POST":
            $controller->store();
            break;
        case "PUT":
            $controller->update($id);
            break;
        case "DELETE":
            $controller->destroy($id);
            break;
    }
    exit;
}

// UserProfile Routes
if ($uri[0] === "profiles") {
    $controller = new UserProfileController();
    $id = $uri[1] ?? null;

    switch($method){
        case "GET":
            $id ? $controller->show($id) : $controller->index();
            break;
        case "POST":
            $controller->store();
            break;
        case "PUT":
            $controller->update($id);
            break;
        case "DELETE":
            $controller->destroy($id);
            break;
    }
    exit;
}

echo json_encode(["error"=>"Route not found"]);
