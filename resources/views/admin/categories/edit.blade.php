@extends('layouts.admin')
@section('content')
<div class="mb-6"><h2 class="text-2xl font-bold">Chỉnh sửa Danh Mục</h2></div>
<div class="bg-white shadow rounded-lg p-6 max-w-lg">
    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Tên danh mục</label>
            <input type="text" name="name" value="{{ $category->name }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm border p-2 focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Cập nhật</button>
        <a href="{{ route('admin.categories.index') }}" class="ml-2 text-gray-600">Hủy</a>
    </form>
</div>
@endsection
