@extends('layouts.admin')
@section('content')
<div class="mb-6"><h2 class="text-2xl font-bold">Sửa Con Trỏ</h2></div>
<div class="bg-white shadow rounded-lg p-6 max-w-lg">
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
            <ul>
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('admin.cursors.update', $cursor) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Tên con trỏ</label>
            <input type="text" name="name" value="{{ $cursor->name }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm border p-2" required>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Danh mục</label>
            <select name="category_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm border p-2" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $cursor->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Đổi Hình ảnh (Để trống nếu không đổi)</label>
            <input type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500">
            <div class="mt-2"><img src="{{ Storage::url($cursor->image) }}" class="h-16 rounded bg-gray-100"></div>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Đổi File (Để trống nếu không đổi)</label>
            <input type="file" name="file_download" class="mt-1 block w-full text-sm text-gray-500">
        </div>
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Cập nhật</button>
        <a href="{{ route('admin.cursors.index') }}" class="ml-2 text-gray-600">Hủy</a>
    </form>
</div>
@endsection
