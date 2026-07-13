<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function create()
    {
        return view('categories.create'); #Dashboard -> the folder name
    }

        public function store(Request $request)
    {

        $request->validate([
            'name'=> 'required|string|max:255',
        ]);
     Category::create([
        'name'=>$request->name,
     ]);
     return redirect()->back()->with('success','category craeted successfully');
    }


        public function index()
    {
        $categories=Category::all();
        return view('categories.index',compact('categories')); #Dashboard -> the folder name
    }

            public function destroy($id)
    {
        $category=Category::findOrFail($id);
        $category->delete();
        return redirect()->back()->with('success','category deleted successfully');
    }

    
        public function edit($id)
    {
        $category=Category::findOrFail($id);
        return view('categories.edit',compact('category')); #Dashboard -> the folder name
    }

    public function update(Request $request, $id)
    {
        $category=Category::findOrFail($id);
        $category->update([
            'name'=> $request->name,
        ]);
        return redirect()->back()->with('success','category deleted successfully');
    }
}
