@extends('layouts.app')

@section('content')
<h1>Edit Task</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('tasks.update', $task->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="input-group mb-3">
        <input type="text" name="title" class="form-control" value="{{ $task->title }}" required>
        <button class="btn btn-primary">Update</button>
    </div>
</form>

<a href="{{ route('tasks.index') }}" class="btn btn-secondary">Back</a>
@endsection
