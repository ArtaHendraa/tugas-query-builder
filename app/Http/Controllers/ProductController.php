<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use function Laravel\Prompts\table;

class ProductController extends Controller
{
    public function index()
    {
        $products = DB::table('products')
            ->leftJoin('categories', 'products.id_category', '=', 'categories.id')
            ->select(
                'products.*',
                'categories.category'
            )
            ->get();

        return view('products', compact('products'));
    }

    function create()
    {
        return view('add');
    }

    public function store(Request $request)
    {
        // Insert category dulu
        $idCategory = DB::table('categories')->insertGetId([
            'category' => $request->category,
        ]);

        // Insert product
        DB::table('products')->insert([
            'name' => $request->name,
            'id_category' => $idCategory,
            'qty' => $request->qty,
            'purchase_price' => $request->purchase_price,
            'sell_price' => $request->sell_price,
        ]);

        return redirect()->route('products')->with('success', 'Product berhasil ditambahkan!');
    }


    function edit($id)
    {
        $product = DB::table('products')
            ->leftJoin('categories', 'products.id_category', '=', 'categories.id')
            ->select('products.*', 'categories.category')
            ->where('products.id', $id)
            ->first();

        return view('edit', compact('product'));
    }

    function update(Request $request ,$id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        DB::table('products')->where('id', $id)->update(
            [
                'name' => $request->name,
                'qty' => $request->qty,
                'purchase_price' => $request->purchase_price,
                'sell_price' => $request->sell_price,
            ]
        );

        DB::table('categories')->where('id', $product->id_category)->update(
            [
                'category' => $request->category,
            ]
        );
        return redirect()->route('products')->with('success', 'Product updated!');
    }

    function destroy($id)
    {
        DB::table('products')->where('id', $id)->delete();

        return redirect('products');
    }
}
