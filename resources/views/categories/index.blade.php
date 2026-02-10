{{-- resources/views/categories/index.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>التصنيفات</h1>
        <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">إضافة تصنيف جديد</a>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>العنوان</th>
                    <th>الوصف</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->title }}</td>
                        <td>{{ $category->description }}</td>
                        <td>
                           <a href="{{ route('categories.show', $category->id) }}" class="btn btn-info">عرض</a>
                            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning">تعديل</a>
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">حذف</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
