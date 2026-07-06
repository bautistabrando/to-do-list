<!DOCTYPE html>
<html>
<head>
    <title>My To-Do List</title>
</head>
<body>
    <h1>My To-Do List</h1>

    <form action="/tasks" method="POST">
        @csrf
        <input type="text" name="title" placeholder="New task..." required>
        <button type="submit">Add Task</button>
    </form>

    <ul>
        @foreach ($tasks as $task)
            <li>{{ $task->title }}</li>
        @endforeach
    </ul>
    <ul>
    @foreach ($tasks as $task)
        <li>
            <form action="/tasks/{{ $task->id }}" method="POST" style="display:inline;">
                @csrf
                @method('PATCH')
                <input type="checkbox" onchange="this.form.submit()" {{ $task->completed ? 'checked' : '' }}>
            </form>

            <span style="{{ $task->completed ? 'text-decoration: line-through;' : '' }}">
                {{ $task->title }}
            </span>

            <form action="/tasks/{{ $task->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </li>
    @endforeach
</ul>
</body>
</html>