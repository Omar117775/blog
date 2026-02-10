{{-- resources/views/posts/edit.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>تعديل المقال</h1>
        <form action="{{ route('posts.update', $post->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="title">العنوان</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ $post->title }}" required>
            </div>
            <div class="form-group">
                <label for="description">الوصف</label>
                <textarea name="description" id="description" class="form-control">{{ $post->description }}</textarea>
            </div>
            <div class="form-group">
                <label for="content">المحتوى</label>
                <textarea name="content" id="content" class="form-control">{{ $post->content }}</textarea>
            </div>
            <div class="form-group">
                <label for="category_id">التصنيف</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $post->category_id == $category->id ? 'selected' : '' }}>{{ $category->title }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-success mt-3">تحديث</button>
        </form>
    </div>
@endsection
