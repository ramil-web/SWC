<!DOCTYPE html>
<html lang="">
<head>
    <meta charset="UTF-8">
    <title>Новая задача</title>
</head>
<body>
    <h1>Вам назначена новая задача!</h1>
    <p><strong>Проект:</strong> {{ $project->name }}</p>
    <p><strong>Задача:</strong> {{ $task->title }}</p>
    <p><strong>Описание:</strong> {{ $task->description }}</p>
    @if($task->due_date)
        <p><strong>Срок выполнения:</strong> {{ $task->due_date->format('Y-m-d') }}</p>
    @endif
    <p>Пожалуйста, приступайте к выполнению задачи.</p>
</body>
</html>
