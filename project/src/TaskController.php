<?php

require_once __DIR__ . '/TaskRepository.php';

class TaskController
{
    private TaskRepository $repo;

    public function __construct()
    {
        $this->repo = new TaskRepository();
        header('Content-Type: application/json');
    }

    // POST create task (JSON body)
    public function createTask(): void
    {
        $data = json_decode(file_get_contents("php://input"), true);
        if (empty($data['title']) || empty($data['description'])) {
            http_response_code(400);
            echo json_encode(["error" => "Title and description are required for task"]);
            return;
        }
        $task = $this->repo->createTask($data['title'], $data['description']);
        http_response_code(201);
        echo json_encode($task);
    }

    // URL-based quick add
    public function createTaskFromRequest(string $title, string $description): void
    {
        if (empty($title) || empty($description)) {
            http_response_code(400);
            echo json_encode(["error" => "Title and description are required for task"]);
            return;
        }
        $task = $this->repo->createTask($title, $description);
        http_response_code(201);
        echo json_encode($task);
    }

    public function getAllTasks(): void
    {
        echo json_encode($this->repo->getAllTasks());
    }

    public function getTaskById(int $id): void
    {
        $task = $this->repo->getTaskById($id);
        if (!$task) {
            http_response_code(404);
            echo json_encode(["error" => "Task not found"]);
            return;
        }
        echo json_encode($task);
    }

    public function deleteTask(int $id): void
    {
        $deleted = $this->repo->deleteTask($id);
        if (!$deleted) {
            http_response_code(404);
            echo json_encode(["error" => "Task not found"]);
            return;
        }
        echo json_encode(["message" => "Task deleted successfully"]);
    }
}
