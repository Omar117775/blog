{{-- resources/views/categories/create.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>إضافة تصنيف جديد</h1>
        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="title">العنوان</label>
                <input type="text" name="title" id="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="description">الوصف</label>
                <textarea name="description" id="description" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-success mt-3">إضافة</button>
        </form>
    </div>
@endsection
