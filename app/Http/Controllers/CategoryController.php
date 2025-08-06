<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    //index
    public function index()
    {
        $categories = Category::paginate(10);
        return view('pages.categories.index', compact('categories'));
    }

    //create
    public function create()
    {
        return view('pages.categories.create');
    }

    //store
    public function store(Request $request)
    {
        // 1. Validasi permintaan
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // 2. Simpan model produk, dan dapatkan ID-nya setelah disimpan
        $category = new Category;
        $category->name = $request->name;
        $category->description = $request->description;
        $category->save();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $image_name = $category->id . '.' . $image->getClientOriginalExtension();
            $image->move(storage_path('app/public/categories'), $image_name);

            $category->image = 'storage/categories/' . $image_name;
            $category->save();
        }

        return redirect()->route('categories.index')->with('success', 'Category created successfully');
    }
    //show
    public function show($id)
    {
        $category = Category::find($id);
        return view('pages.categories.show', compact('category'));
    }

    //edit
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('pages.categories.edit', compact('category'));
    }
    //update
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',

        ]);

        //update the requestf
        $category = Category::findOrFail($id);
        $category->name = $request->name;
        $category->description = $request->description;

         if ($request->hasFile('image')) {
    // Hapus gambar lama jika ada
    if ($category->image) {
        // Ambil nama file dari path dan hapus file lama dari public storage
        Storage::delete(str_replace('storage/', 'public/', $category->image));
    }

    // Simpan gambar baru menggunakan metode 'move' untuk memaksa path
    $image = $request->file('image');
    $image_name = $category->id . '.' . $image->getClientOriginalExtension();
    $image->move(storage_path('app/public/categories'), $image_name);

    // Perbarui path gambar di database
    $category->image = 'storage/categories/' . $image_name;
}

$category->save(); // Simpan perubahan model

    return redirect()->route('categories.index')->with('success', 'Category updated successfully');
    }
    //destroy
      public function destroy($id)
        {
            $category = Category::find($id);
            $category->delete();

            return redirect()->route('categories.index')->with('success', 'Category deleted successfully');

        }
}
