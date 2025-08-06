<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    //index
    public function index()
    {
        $products = Product::paginate(10);
        return view('pages.products.index', compact('products'));
    }

    //create
     public function create()
    {
        $categories  = DB::table('categories')->get();
        return view('pages.products.create', compact('categories'));
    }
    //store
    // store
public function store(Request $request)
{
    // 1. Validasi permintaan
    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'price' => 'required|numeric',
        'category_id' => 'required',
        'stock' => 'required|numeric',
        'status' => 'required|boolean',
        'is_favorite' => 'required|boolean',
        'image' => 'image|nullable|max:2048', // Tambahkan validasi untuk file gambar
    ]);

    // 2. Simpan model produk, dan dapatkan ID-nya setelah disimpan
    $product = new Product;
    $product->name = $request->name;
    $product->description = $request->description;
    $product->price = $request->price;
    $product->category_id = $request->category_id;
    $product->stock = $request->stock;
    $product->status = $request->status;
    $product->is_favorite = $request->is_favorite;

    $product->save(); // Simpan model produk untuk mendapatkan ID

    // 3. Simpan gambar menggunakan ID yang sudah ada
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $image_name = $product->id . '.' . $image->getClientOriginalExtension();

        // Simpan gambar secara manual ke jalur yang benar
        $image->move(storage_path('app/public/products'), $image_name);

        $product->image = 'storage/products/' . $image_name;
        $product->save();
    }

    return redirect()->route('products.index')->with('success', 'Product created successfully');
}
    //show
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('pages.products.show');
    }
    //edit
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = DB::table('categories')->get();
        return view('pages.products.edit', compact('product', 'categories'));
    }
    //update
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required',
            'stock' => 'required|numeric',
            'status' => 'required|boolean',
            'is_favorite' => 'required|boolean',
        ]);

        //update the request
        $product = Product::findOrFail($id);
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->category_id = $request->category_id;
        $product->stock = $request->stock;
        $product->status = $request->status;
        $product->is_favorite = $request->is_favorite;
        $product->save();

        if($request->hasFile('image')){
            $image = $request->file('image');
            $image->storeAs('public/products', $product->id . '.' . $image->getClientOriginalExtension());
            $product->image = 'storage/products/' . $product->id . '.' . $image->getClientOriginalExtension();
            $product->save();
            
            // $image_name = $product->id . '.' . $image->getClientOriginalExtension();
            // $image->storeAs('public/products', $image_name);
            // $product->image = 'storage/products/' . $image_name;
            // $product->save();
        }

        return redirect()->route('products.index')->with('success', 'Product updated successfully');
    }


    //destroy
    public function destroy($id)
    {
        $product = Product::find($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully');

    }
}
