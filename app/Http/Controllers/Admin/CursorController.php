<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Cursor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CursorController extends Controller
{
    public function index()
    {
        $cursors = Cursor::with('category')->latest()->paginate(10);
        return view('admin.cursors.index', compact('cursors'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.cursors.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|image|max:2048',
            'file_download' => 'required|file|max:5120',
        ]);

        $imagePath = $request->file('image')->store('cursors/images', 'public');
        $filePath = $request->file('file_download')->store('cursors/files', 'public');

        Cursor::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'image' => $imagePath,
            'file_download' => $filePath,
        ]);

        return redirect()->route('admin.cursors.index')->with('success', 'Đã thêm con trỏ thành công.');
    }

    public function edit(Cursor $cursor)
    {
        $categories = Category::all();
        return view('admin.cursors.edit', compact('cursor', 'categories'));
    }

    public function update(Request $request, Cursor $cursor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
            'file_download' => 'nullable|file|max:5120',
        ]);

        $data = [
            'name' => $request->name,
            'category_id' => $request->category_id,
        ];

        if ($request->hasFile('image')) {
            if ($cursor->image) Storage::disk('public')->delete($cursor->image);
            $data['image'] = $request->file('image')->store('cursors/images', 'public');
        }

        if ($request->hasFile('file_download')) {
            if ($cursor->file_download) Storage::disk('public')->delete($cursor->file_download);
            $data['file_download'] = $request->file('file_download')->store('cursors/files', 'public');
        }

        $cursor->update($data);

        return redirect()->route('admin.cursors.index')->with('success', 'Cập nhật thành công.');
    }

    public function destroy(Cursor $cursor)
    {
        if ($cursor->image) Storage::disk('public')->delete($cursor->image);
        if ($cursor->file_download) Storage::disk('public')->delete($cursor->file_download);
        $cursor->delete();
        return redirect()->route('admin.cursors.index')->with('success', 'Đã xóa con trỏ.');
    }
}
