<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Cursor;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Cursor::with('category');

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        $cursors = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::all();

        return view('home', compact('cursors', 'categories'));
    }
}
