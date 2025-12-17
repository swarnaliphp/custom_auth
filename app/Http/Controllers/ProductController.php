<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = DB::table('products')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name'=> 'required',
            'price'       => 'required',
            'size'        => 'required|array',
            'image'       => 'required|mimes:jpg,png,jpeg|max:2048',
            'description' => 'required'
        ]);

        $imageName = null;

        // Upload image
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/uploads'), $imageName);
        }

        // Insert into DB using query builder
        DB::table('products')->insert([
            'product_name' => $request->product_name,
            'price'        => $request->price,
            'description'  => $request->description,
            'size'         => json_encode($request->size),
            'image'        => $imageName,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Product created successfully.');
    }

    public function edit($id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        if (!$product) abort(404);

        $product->size = json_decode($product->size, true);

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'product_name'=> 'required',
            'price'       => 'required',
            'size'        => 'required',
            'description' => 'required',
            'image'       => 'nullable|mimes:jpg,png,jpeg|max:2048',
        ]);

        $product = DB::table('products')->where('id', $id)->first();

        if (!$product) abort(404);

        $imageName = $product->image;

        // Image Update
        if ($request->hasFile('image')) {

            // Delete old image
            $oldImage = public_path('uploads/' . $product->image);
            if (file_exists($oldImage)) unlink($oldImage);

            // Upload new image
            $file = $request->file('image');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/uploads'), $imageName);
        }

        // Update using Query Builder
        DB::table('products')->where('id', $id)->update([
            'product_name' => $request->product_name,
            'price'        => $request->price,
            'description'  => $request->description,
            'size'         => json_encode($request->size),
            'image'        => $imageName,
            'updated_at'   => now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Product updated successfully.');
    }

    public function destroy($id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        if ($product->image) {
            $imgPath = public_path('uploads/' . $product->image);
            if (file_exists($imgPath)) unlink($imgPath);
        }

        DB::table('products')->where('id', $id)->delete();

        return redirect()->route('dashboard')->with('success', 'Product deleted successfully.');
    }
}
