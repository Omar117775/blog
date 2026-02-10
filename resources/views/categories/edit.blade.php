{{-- resources/views/categories/edit.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>تعديل التصنيف</h1>
        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="title">العنوان</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ $category->title }}" required>
            </div>
            <div class="form-group">
                <label for="description">الوصف</label>
                <textarea name="description" id="description" class="form-control">{{ $category->description }}</textarea>
            </div>
            <button type="submit" class="btn btn-success mt-3">تحديث</button>
        </form>
    </div>
@endsection
