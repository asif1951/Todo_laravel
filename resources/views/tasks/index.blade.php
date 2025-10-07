@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center">
    <div class="col-lg-8 col-md-10">

        <!-- Todo List Container -->
        <div class="p-4 rounded" style="
            background-color: #f8f9fa;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        ">
            
            <!-- Title -->
            <h1 class="text-center mb-4 text-primary">📝 Todo List</h1>

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Add Task Form -->
            <form action="{{ route('tasks.store') }}" method="POST" class="mb-4">
                @csrf
                <div class="input-group" style="box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    <input type="text" name="title" class="form-control" placeholder="Add new task" required>
                    <button class="btn btn-primary">Add Task</button>
                </div>
            </form>

            <!-- Active Tasks Table -->
            <h3 class="mb-3 text-secondary">Active Tasks</h3>
            <table class="table table-hover table-bordered" style="box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                <thead class="table-primary">
                    <tr>
                        <th>Task</th>
                        <th>Status</th>
                        <th style="width: 180px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tasks->where('completed', false) as $task)
                    <tr>
                        <td>{{ $task->title }}</td>
                        <td>Pending</td>
                        <td class="text-nowrap">
                            <a href="{{ route('tasks.complete', $task->id) }}" class="btn btn-sm btn-success mb-1">Complete</a>
                            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-warning mb-1">Edit</a>
                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger mb-1">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Completed Tasks with Total Count -->
            @php
                $completedTasks = $tasks->where('completed', true);
            @endphp
            <h3 class="mt-5 mb-3 text-success text-center">
                ✅ Completed Tasks (Total: {{ $completedTasks->count() }})
            </h3>
            <table class="table table-hover table-bordered" style="box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                <thead class="table-success">
                    <tr>
                        <th>Task</th>
                        <th style="width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($completedTasks as $task)
                    <tr class="table-success">
                        <td style="text-decoration: line-through;">{{ $task->title }}</td>
                        <td class="text-nowrap">
                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div> <!-- End Container -->
    </div>
</div>
@endsection
