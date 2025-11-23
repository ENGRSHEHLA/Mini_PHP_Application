<?php

class TaskRepository
{
    private string $file;

    public function __construct()
    {
        $this->file = __DIR__ . '/../data/tasks.json';
    }

    public function getAllTasks(): array
    {
        if (!file_exists($this->file)) return [];
        $content = file_get_contents($this->file);
        return json_decode($content, true) ?? [];
    }

    private function saveTasks(array $tasks): void
    {
        file_put_contents($this->file, json_encode($tasks, JSON_PRETTY_PRINT));
    }

    public function createTask(string $title, string $description): array
    {
        $tasks = $this->getAllTasks();
        $newId = empty($tasks) ? 1 : max(array_column($tasks, 'id')) + 1;

        $newTask = [
            'id' => $newId,
            'title' => $title,
            'description' => $description
        ];

        $tasks[] = $newTask;
        $this->saveTasks($tasks);
        return $newTask;
    }

    public function getTaskById(int $id): ?array
    {
        $tasks = $this->getAllTasks();
        foreach ($tasks as $task) {
            if ($task['id'] == $id) return $task;
        }
        return null;
    }

    public function deleteTask(int $id): bool
    {
        $tasks = $this->getAllTasks();
        $filtered = array_filter($tasks, fn($t) => $t['id'] != $id);
        if (count($tasks) === count($filtered)) return false;
        $this->saveTasks(array_values($filtered));
        return true;
    }
}
