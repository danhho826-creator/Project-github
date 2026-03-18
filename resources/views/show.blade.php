<!-- <!DOCTYPE html>
<html>
<body>
    @isset($task)
    <h1>Chi tiết công việc: {{ $task->title }}</h1> 
    <p>Mã công việc: {{ $task->id }}</p>
    <p>Mô tả: {{ $task->description }}</p> 
    @endisset
    <a href="/tasks">Quay lại danh sách</a>
</body>
</html> -->
@extends('layouts.app')
@section('title', $task->title)
@section('content')
    <p>Mã công việc: {{ $task->id }}</p>
    <p>Mô tả: {{ $task->description }}</p>
@endsection