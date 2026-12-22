<h1>Edit Task</h1>

<form method="POST" action="{{ route('tasks.update', $task) }}">
    @csrf
    @method('PUT')
    <input name="title" value="{{ $task->title }}">
    <label><input type="checkbox" name="done" {{ $task->done ? 'checked' : '' }}> Done</label>
    <button>Update</button>
</form>