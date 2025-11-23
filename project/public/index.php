<?php

require_once __DIR__ . '/../src/TaskController.php';

$controller = new TaskController();

$Mymethod = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;
$action = $_GET['action'] ?? null;

// Simple routing
switch ($Mymethod) {

    case 'POST':
        $controller->createTask();
        break;

    case 'GET':

        // DELETE via URL
        if ($id && $action === 'delete') {
            $controller->deleteTask((int)$id);
            break;
        }

        // QUICK ADD via URL
        if ($action === 'add' && isset($_GET['title']) && isset($_GET['description'])) {
            $controller->createTaskFromRequest($_GET['title'], $_GET['description']);
            break;
        }

        // GET by ID
        if ($id) {
            $controller->getTaskById((int)$id);
            break;
        }

        // GET all tasks
        $controller->getAllTasks();
        break;

    default:
        http_response_code(404);
        echo json_encode(["error" => "Route not found"]);
}
