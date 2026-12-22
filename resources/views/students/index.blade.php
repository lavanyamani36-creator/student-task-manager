@extends('layouts.app')

@section('content')
<div class="top">
    <h1>🎓 Student Records</h1>
    <a class="btn btn-primary" href="{{ route('students.create') }}">+ Add Student</a>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Year</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($students as $student)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
            <td>{{ $student->department }}</td>
            <td><span class="year">Year {{ $student->year }}</span></td>
            <td>
                <div class="actions">
                    <a class="btn btn-edit" href="{{ route('students.edit', $student) }}">Edit</a>
                    <form method="POST" action="{{ route('students.destroy', $student) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn-delete">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="empty">No students found. Click "Add Student" to create one!</td></tr>
    @endforelse
    </tbody>
</table>
@endsection