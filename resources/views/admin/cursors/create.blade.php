@extends('layouts.admin')
@section('content')
<div class="mb-6"><h2 class="text-2xl font-bold">Thêm Con Trỏ Mới</h2></div>
<div class="bg-white shadow rounded-lg p-6 max-w-lg">
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            <ul>
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('admin.cursors.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Tên con trỏ</label>
            <input type="text" name="name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm border p-2 focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Danh mục</label>
            <select name="category_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm border p-2" required>
                <option value="">Chọn danh mục</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Hình ảnh minh họa</label>
            <input type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">File tải về (.cur, .zip)</label>
            <input type="file" name="file_download" class="mt-1 block w-full text-sm text-gray-500" required>
        </div>
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Lưu</button>
        <a href="{{ route('admin.cursors.index') }}" class="ml-2 text-gray-600">Hủy</a>
    </form>
</div>
@endsection
