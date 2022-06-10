<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories.index');
    }

    public function show($id){
        $category = Category::find($id);
        $products = $category->products()->paginate(12);
        return view('categories.show', [
            'products' => $products,
            'category' => $category,
        ]);
    }

    public function edit($id)
    {
        $category = Category::find($id);
        return view('categories.edit')->with('category', $category);
    }

    public function destroy($id)
    {
        Category::find($id)->delete();
        return redirect()->back()->with('success', 'Category successfully deleted');
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
        ]);

        $category = Category::find($request->id);
        $category->title = $request->name;
        $category->description = $request->description;
        $category->save();

        return redirect()->route('categories.index')->with('success', 'Category successfully modified');
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
        ]);

        $category = new Category();
        $category->title = $request->name;
        $category->description = $request->description;
        $category->save();

        return redirect()->back()->with('success', 'Category successfully added');
    }
}
