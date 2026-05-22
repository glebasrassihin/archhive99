<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('status', 'approved')->latest()->take(12)->get();
        return view('welcome', compact('products'));
    }

    public function catalog(Request $request)
    {
    $query = Product::where('status', 'approved');
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }
    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }
    if ($request->filled('brand')) {
        $query->where('brand', 'like', '%' . $request->brand . '%');
    }
    if ($request->filled('size')) {
        $query->where('size', $request->size);
    }
    if ($request->filled('price_min')) {
        $query->where('price', '>=', $request->price_min);
    }
    if ($request->filled('price_max')) {
        $query->where('price', '<=', $request->price_max);
    }
    switch ($request->sort) {
        case 'price_asc':
            $query->orderBy('price', 'asc');
            break;
        case 'price_desc':
            $query->orderBy('price', 'desc');
            break;
        case 'newest':
            $query->orderBy('created_at', 'desc');
            break;
        default:
            $query->latest();
    }
    $products = $query->paginate(24)->withQueryString();
    $categories = Category::all();
    $brands = Product::where('status', 'approved')->whereNotNull('brand')->distinct()->pluck('brand');
    $sizes = Product::where('status', 'approved')->whereNotNull('size')->distinct()->pluck('size');
    return view('catalog', compact('products', 'categories', 'brands', 'sizes'));
}

    public function show($id)
    {
        $product = Product::with('images', 'user')->findOrFail($id);
        $product->increment('views');
        return view('product.show', compact('product'));
    }

    public function create()
{
    $categories = Category::all();
    return view('product.create', compact('categories'));
}

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:50',
            'description' => 'required|string',
            'condition' => 'required|string',
            'price' => 'required|numeric|min:0',
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $product = Product::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'name' => $request->name,
            'brand' => $request->brand,
            'model' => $request->model ?? null,
            'year' => $request->year ?? null,
            'size' => $request->size,
            'description' => $request->description,
            'condition' => $request->condition,
            'price' => $request->price,
            'status' => 'pending',
            'views' => 0
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_main' => ($index === 0)
                ]);
            }
        }

        return redirect()->route('my.products')->with('success', 'Товар добавлен и отправлен на модерацию');
    }

    public function myProducts()
    {
    $products = Product::where('user_id', auth()->id())->with('mainImage')->get();
    return view('product.my', compact('products'));
    }

    public function edit($id)
    {
        if (auth()->user()->role_id == 3) {
            $product = Product::findOrFail($id);
        } else {
            $product = Product::where('user_id', auth()->id())->findOrFail($id);
        }
        $categories = Category::all();
        return view('product.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
    if (auth()->user()->role_id == 3) {
        $product = Product::findOrFail($id);
    } else {
        $product = Product::where('user_id', auth()->id())->findOrFail($id);
    }
    
    $request->validate([
        'name' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'price' => 'required|numeric|min:0',
        'description' => 'required|string',
        'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
    ]);
    $product->update($request->only([
        'name', 'category_id', 'brand', 'model', 'year', 
        'size', 'description', 'condition', 'price'
    ]));
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $path = $image->store('products', 'public');
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'is_main' => !$product->mainImage
            ]);
        }
    }

    return redirect()->route('my.products')->with('success', 'Товар обновлён');
    }

    public function destroy($id)
    {
        $product = Product::where('user_id', auth()->id())->findOrFail($id);
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }
        
        $product->delete();
        
        return redirect()->route('my.products')->with('success', 'Товар удалён');
    }
}