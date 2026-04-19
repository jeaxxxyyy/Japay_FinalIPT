<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    private $categories = [
        ['id' => 1, 'name' => 'Lips', 'emoji' => '💋', 'products' => 5],
        ['id' => 2, 'name' => 'Eyes', 'emoji' => '👁', 'products' => 8],
        ['id' => 3, 'name' => 'Face', 'emoji' => '🌸', 'products' => 12],
        ['id' => 4, 'name' => 'Cheeks', 'emoji' => '🌹', 'products' => 6],
        ['id' => 5, 'name' => 'Skincare', 'emoji' => '💅', 'products' => 9],
    ];

    public function index()
    {
        return view('admin.categories.index', ['categories' => $this->categories]);
    }

    public function store(Request $request)
    {
        return back()->with('success', 'Category added!');
    }

    public function destroy($id)
    {
        return back()->with('error', 'Category deleted');
    }
}
