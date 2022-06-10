<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller
{
    public function index()
    {
        return view('products.index');
    }

    public function shop()
    {
        $products = Product::orderBy('id', 'DESC')->has('category')->limit(9)->get();
        return view('shop')->with('products', $products);
    }

    public function show($id)
    {
        $product = Product::find($id);
        $products = Product::where('category_id', '=', $product->category_id)->where('id', '!=', $product->id)->inRandomOrder()->limit(4)->get();
        return view('products.show')->with([
            'product' => $product,
            'products' => $products
        ]);
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create')->with('categories', $categories);
    }

    public function destroy($id)
    {
        Product::find($id)->delete();;
        return redirect()->back()->with('success', 'Product successfully deleted');
    }

    public function edit($id)
    {
        $categories = Category::all();
        $product = Product::find($id);
        return view('products.edit', compact('categories', 'product'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'price' => ['required', 'int', 'min:1' ],
            'stock' => ['required', 'int', 'min:1' ],
            'category_id' => ['required', 'int', 'exists:App\Models\Category,id' ],
        ]);

        $product = Product::find($request->id);
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->category_id = $request->category_id;
        $product->save();

        return redirect()->back()->with('success', 'Product successfully modified');

    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'price' => ['required', 'int', 'min:1' ],
            'stock' => ['required', 'int', 'min:1' ],
            'category_id' => ['required', 'int', 'exists:App\Models\Category,id' ],
            'images' => 'required',
            'images.*' => "mimes:jpg,png,jpeg|max:10240" //10MB
        ]);

        $input_data = $request->all();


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






        return redirect()->back()->with('success', 'Product created successfully!');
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
                    "url" => $product->images()->first()->url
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
            "url" => $product->images()->first()->url
        ];
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }
}
