@extends('layouts.admin')
@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Danh sách Con Trỏ</h2>
    <a href="{{ route('admin.cursors.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded shadow hover:bg-indigo-700">Thêm mới</a>
</div>
<div class="bg-white shadow overflow-hidden sm:rounded-lg">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hình ảnh</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tên</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Danh mục</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">File</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hành động</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($cursors as $cursor)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap">
                    <img src="{{ Storage::url($cursor->image) }}" class="h-10 w-10 object-contain bg-gray-100 rounded">
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ $cursor->name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $cursor->category->name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm"><a href="{{ Storage::url($cursor->file_download) }}" target="_blank" class="text-blue-500 underline">Tải</a></td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex gap-2 items-center h-full">
                    <a href="{{ route('admin.cursors.edit', $cursor) }}" class="text-indigo-600 hover:text-indigo-900">Sửa</a>
                    <form action="{{ route('admin.cursors.destroy', $cursor) }}" method="POST" onsubmit="return confirm('Xóa con trỏ này?');" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">Xóa</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $cursors->links() }}</div>
@endsection
