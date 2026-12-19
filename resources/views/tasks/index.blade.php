<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Tracker - Tasks</title>
</head>

<body>
    <h1>Campus Tasks</h1>

    <ul>
        @foreach ($tasks as $task)
        <li>
            <strong>{{ $task->title }}</strong>
            @if ($task->subject)
            - {{ $task->subject }}
            @endif
            @if ($task->due_date)
            (Due: {{ $task->due_date }})
            @endif
            — {{ $task->is_completed ? 'Completed' : 'Pending' }}

            <form action="/tasks/{{ $task->id }}/toggle" method="POST" style="display:inline;">
                @csrf
                @method('PATCH')
                <button type="submit">
                    {{ $task->is_completed ? 'Mark Pending' : 'Mark Done' }}
                </button>
            </form>


            <a href="/tasks/{{ $task->id }}/edit">Edit</a>

            
            <form action="/tasks/{{ $task->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </li>
        @endforeach
    </ul>



    <form action="/tasks" method="POST">
        @csrf
        <div>
            <input type="text" name="title" placeholder="Task title" required>
            <input type="text" name="subject" placeholder="Subject (optional)">
            <input type="date" name="due_date">
            <button type="submit">Add Task</button>
        </div>
    </form>
    <hr>


</body>

</html>