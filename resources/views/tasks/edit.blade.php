@extends('layouts.app')

@section('content')

<h2>Sửa công việc</h2>

<form action="{{ route('tasks.update', $task->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Tiêu đề</label>
        <input type="text" name="title" 
               value="{{ $task->title }}" 
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Mô tả</label>
        <textarea name="description" 
                  class="form-control">{{ $task->description }}</textarea>
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" 
               name="is_completed" 
               value="1"
               class="form-check-input"
               {{ $task->is_completed ? 'checked' : '' }}>
        <label class="form-check-label">Đã hoàn thành</label>
    </div>

    <button class="btn btn-primary">Cập nhật</button>
</form>

@endsection