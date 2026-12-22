<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Tasks</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 40px 16px;
        }
        .card {
            max-width: 720px;
            margin: auto;
            background: #fff;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,.08);
        }
        h1 { margin-top: 0; color: #1f2937; }
        .error { color: #dc2626; margin-bottom: 12px; }

        .add-form { display: flex; gap: 8px; margin-bottom: 24px; }
        .add-form input {
            flex: 1;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
        }
        button, .btn {
            padding: 8px 14px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            color: #fff;
        }
        .btn-add { background: #4f46e5; }
        .btn-edit { background: #f59e0b; }
        .btn-delete { background: #ef4444; }
        button:hover, .btn:hover { opacity: .85; }

        table { width: 100%; border-collapse: collapse; }
        th {
            text-align: left;
            background: #4f46e5;
            color: #fff;
            padding: 12px;
        }
        th:first-child { border-top-left-radius: 8px; }
        th:last-child { border-top-right-radius: 8px; }
        td { padding: 12px; border-bottom: 1px solid #e5e7eb; }
        tr:hover td { background: #f9fafb; }

        .badge {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }
        .done { background: #d1fae5; color: #065f46; }
        .pending { background: #fef3c7; color: #92400e; }
        .actions { display: flex; gap: 6px; }
        .empty { text-align: center; color: #6b7280; padding: 24px; }
    </style>
</head>
<body>
<div class="card">
    <h1>My Tasks</h1>

    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form class="add-form" method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <input name="title" placeholder="New task ">
        <button class="btn-add">Add</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($tasks as $task)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $task->title }}</td>
                <td>
                    <span class="badge {{ $task->done ? 'done' : 'pending' }}">
                        {{ $task->done ? 'Done' : 'Pending' }}
                    </span>
                </td>
                <td>
                    <div class="actions">
                        <a class="btn btn-edit" href="{{ route('tasks.edit', $task) }}">Edit</a>
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="empty">No task. add Task!</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>