<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Task - Campus Tracker</title>
</head>

<body>
  <h1>Edit Task</h1>

  <form action="/tasks/{{ $task->id }}" method="POST">
    @csrf
    @method('PUT')
    <div>
      <input type="text" name="title" value="{{ $task->title }}" required>
      <input type="text" name="subject" value="{{ $task->subject }}" placeholder="Subject (optional)">
      <input type="date" name="due_date" value="{{ $task->due_date }}">
      <button type="submit">Save Changes</button>
    </div>
  </form>

  <br>
  <a href="/tasks">Back to Tasks</a>
</body>

</html>