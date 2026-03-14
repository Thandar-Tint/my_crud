<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function create(){
        return view('product.create');

    }
    
    public function store(Request $request){ //Data အားလုံးကို Laravel ရဲ့ Request object ထဲမှာ လက်ခံ
        //dd($request);
        //dd($request->name);
        $data = $request->validate([
            'name'=>'required', 
            'qty'=>'required|numeric', 
            'price'=>'required|decimal:0, 2', //decimal 0-2 နေရာအထိ
            'description'=>'nullable' //မထည့်လည်းရ
        ]);

        //$newProduct=Product::create($data);
        
        Product::create($data);
        return redirect()->route('product.list');

        /*
        Product::create($data) က database ထဲ insert လုပ်တယ်။
        $newProduct ကိုမသုံးလည်းရတယ်။
        Produts, Database table နဲ့ ဆက်နွယ်ထားတဲ့ Model Class (products table ကို ကိုယ်စားပြုတဲ့ model)
        ::create(), Laravel Eloquent မှာရှိတဲ့ method တစ်ခု $data ထဲက validated data တွေကို အသုံးပြုပြီး database ထဲသို့ automatic insert လုပ်ပေးတယ်။
        $data, $request->validate([...]) ကနေလာတဲ့ data ဖြစ်ပြီး, array format (key => value)နဲ့ ပြင်ဆင်ထားပြီဖြစ်တယ်။
        */
    }

    
    public function list(Request $request)
    {
        $products = Product::all();
        //return view('product.list', compact('products'));
        $search = $request->input('search'); //search box- value ကို ယူ
        $products = Product::when($search, function($query, $search) 
        {
        return $query->where('name', 'like', "%{$search}%");
        })->get();
       

        return view('product.list', compact('products'));

        /*
        Product က Laravel Eloquent Model (DB ထဲက products table ကို ကိုင်တဲ့ class)
        Product::, this mean SELECT * FROM products
        
        when(), condition ထည့်မလား မထည့်မလား ဆုံးဖြတ်ပေးတဲ့ helper
        $search က value ရှိရင် second parameter ဖြစ်တဲ့ function ကို run
        $search က null ဖြစ်ရင် function ကို မ run လုပ်ဘဲ pass လုပ်သွားမယ်
        ->get() ဆိုတာက Laravel Eloquent query, query ကို database ထဲ run ပြီး
        matching records တွေကို collection အနေနဲ့ ပြန်ပေး method

        compact('products') က $products variable ကို array format ပြောင်းပြီး view ထဲသို့ ပို့ပေးတာ ပါ။
        Equivalent to ['products' => $products]

        */

    }

   //public function list(Request $request)
    // {
    //     $search = $request->get('search'); //input search value

    //     $products = Product::when($search, function ($q, $search) { //query
    //             $q->where('name', 'like', "%{$search}%"); 
    //         })
    //         ->orderBy('id', 'desc')
    //         ->get(); //execute လုပ်ပြီး resultယူ
        /*
        Product က Laravel Eloquent Model (DB ထဲက products table ကို ကိုင်တဲ့ class)
        Product::, this mean SELECT * FROM products
        when(), condition ထည့်မလား မထည့်မလား ဆုံးဖြတ်ပေးတဲ့ helper
        $search က value ရှိရင် second parameter ဖြစ်တဲ့ function ကို run
        $search က ဗလာ / null ဖြစ်ရင် function ကို မ run လုပ်ဘဲ pass လုပ်သွားမယ်

        */

        // Ajax request / fetch request
        //Browser / JavaScript code က request header ထဲ "X-Requested-With: XMLHttpRequest"
        // if ($request->ajax()) {
        //     return view('product.ajax_rows', compact('products'));
        // }

        /*compact('products') က $products variable ကို array format ပြောင်းပြီး view ထဲသို့ ပို့ပေးတာ ပါ။
        Equivalent to
        ['products' => $products]
        */
        // Normal first load
    //     return view('product.list', compact('products'));
    // }


    public function index()
    {
        // Database ထဲက products table ထဲရှိ data အားလုံးကို ယူမယ်
        //SELECT * FROM products
        $products = Product::all();

        // View ထဲကို ထည့်ပို့မယ်
        //return view('product.index', compact('products')); //(shortcut method)
        //products ဆိုတဲ့ variable ကို array 
        return view('product.index', ['products' => $products]);
        //compact('products')  ⇔  ['products' => $products]
        //purpose က controller ကယူထားတဲ့ data ကို view ထဲကိုပို့

    }


    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('product.index')->with('status', 'Product deleted!');
    }

    // Show the Edit Form
    public function edit(Product $product)
    {
        return view('product.edit', compact('product'));
    }

    // Handle Update Request
    public function update(Request $request, Product $product)
    {   
        /*
        Request $request, Formကနေရရှိတဲ့ input data (name, qty, price...)တွေကိုယူထားတာ။
        Product $product, URL ထဲက product ID ကိုအတိအကျဖမ်းယူပေးပြီး database ထဲက ပြင်မယ့် product ကို automatic ယူပေးတာ။
        */

        // Validate input
        $data = $request->validate([
            'name' => 'required',
            'qty' => 'required|numeric',
            'price' => 'required|numeric',
            'description' => 'nullable'
        ]);

        // Update product
        $product->update($data);

        // Redirect back to list with message
        return redirect()->route('product.list');
    }


}
