<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller
{
    function index(){
        $categories = Category::all();
        return view('products.index')->with('categories', $categories);
    }

    function show($id){
        $product = Product::find($id);
        return view('products.show')->with('product', $product);
    }

    public function create(){
        $categories = Category::all();
        return view('products.create')->with('categories', $categories);
    }

    public function store(Request $request){

        //new product
        $product = new Product();
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->category_id = $request->category_id;
        $product->save();

        foreach ($request->file('images') as $key => $image) {

            $s3filePath = '/images/products/'.$product->id.'/'.$key.'.'.$image->getClientOriginalExtension();
            Storage::put($s3filePath, file_get_contents($image));

            $image = new Image;
            $image->url = $s3filePath;
            $image->product_id = $product->id;
            $image->save();
        }
    }

    public function addToCart($id)
    {
        $product = Product::find($id);
        if(!$product) {
            abort(404);
        }
        $cart = session()->get('cart');
        // if cart is empty then this the first product
        if(!$cart) {
            $cart = [
                $id => [
                    "name" => $product->name,
                    "quantity" => 1,
                    "price" => $product->price,
                    "photo" => $product->description
                ]
            ];
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Product added to cart successfully!');
        }
        // if cart not empty then check if this product exist then increment quantity
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Product added to cart successfully!');
        }
        // if item not exist in cart then add to cart with quantity = 1
        $cart[$id] = [
            "name" => $product->name,
            "quantity" => 1,
            "price" => $product->price,
            "photo" => $product->photo
        ];
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }
}
