<?php


namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    
public function index()
    {
        $products = Product::all();
        
        return view('index', compact('products'));
    }

    public function create()
    {
        
        return view('create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'mota' => 'required',
            'price' => 'required|numeric',
            
           
        ]);

        $data = $request->only(['name', 'mota', 'price',]);

    

        $product = Product::create($data);
       

        return redirect()->route('Admin.products.index')->with('success', 'Product created');
    }
    public function edit(Product $product)
    {
       
        
        return view('Admin.product.edit', compact('product'));
    }
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'mota' => 'required',
            'price' => 'required|numeric',
            
          
        ]);
        $data = $request->all();
       
        $product->update($data);
        
        return redirect()->route('Admin.products.index')->with('success', 'Product updated');
    }
    public function show(Product $product)
    {
        return view('Admin.product.show', compact('product'));
    }
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('Admin.products.index')->with('success', 'Product deleted');
    }
}