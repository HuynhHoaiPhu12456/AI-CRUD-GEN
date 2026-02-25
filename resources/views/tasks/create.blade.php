@extends('layouts.app')

@section('content')

<h2>Thêm công việc</h2>

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf
    
    <div class="mb-3">
        <label>Tiêu đề</label>
        <input type="text" name="title" class="form-control">
    </div>

    <div class="mb-3">
        <label>Mô tả</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Lưu</button>
    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Quay lại</a>
</form>

@endsection