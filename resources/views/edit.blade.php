<h3>Tạo trang tạo công việc mới</h3>
@extends('layouts.app')
@section('title', 'Tạo công việc mới ')
@section('content')
<form action="{{ route('tasks.update', ['task' => $task->id]) }}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <label for="title">Tiêu đề:</label>
        <input type="text" id="title" name="title" required value ="{{ old('title', $task->title) }}">
        @error('title')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div>
        <label for="description">Mô tả:</label>
        <textarea id="description" name="description" required>{{ old('description', $task->description) }}</textarea>
        @error('description')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit">Tạo công việc</button>
    @endsection