@extends('layouts.app')

@section('content')

<h2 class="mb-4">📋 Task Manager</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('tasks.create') }}" class="btn btn-primary mb-3">
    + Thêm công việc
</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Tiêu đề</th>
            <th>Trạng thái</th>
            <th width="200">Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tasks as $task)
        <tr>
            <td>
                {{ $task->title }}
                <br>
                <small>{{ $task->description }}</small>
            </td>
            <td>
                @if($task->is_completed)
                    <span class="badge bg-success">Hoàn thành</span>
                @else
                    <span class="badge bg-warning">Chưa xong</span>
                @endif
            </td>
            <td>
                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                
                <form action="{{ route('tasks.destroy', $task->id) }}" 
                      method="POST" 
                      class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection