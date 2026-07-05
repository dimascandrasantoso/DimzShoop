<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\JokiProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        if ($request->category === 'Jasa Joki') {
            $jokiProducts = JokiProduct::orderBy('price')->get();
            return view('admin.products.index', compact('jokiProducts'));
        }

        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $products = $query->latest()->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:Topup Diamond,Jasa Joki',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('product-images', 'public');
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:Topup Diamond,Jasa Joki',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'status' => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('product-images', 'public');
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function createJoki()
    {
        return view('admin.products.create-joki');
    }

    public function storeJoki(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'icon_class' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('joki-logos', 'public');
        }

        JokiProduct::create($validated);

        return redirect()->route('admin.products.index', ['category' => 'Jasa Joki'])
            ->with('success', 'Tier joki berhasil ditambahkan.');
    }

    public function editJoki(JokiProduct $jokiProduct)
    {
        return view('admin.products.edit-joki', compact('jokiProduct'));
    }

    public function updateJoki(Request $request, JokiProduct $jokiProduct)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'icon_class' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        if ($request->hasFile('logo')) {
            if ($jokiProduct->logo) {
                Storage::disk('public')->delete($jokiProduct->logo);
            }
            $validated['logo'] = $request->file('logo')->store('joki-logos', 'public');
        }

        $jokiProduct->update($validated);

        return redirect()->route('admin.products.index', ['category' => 'Jasa Joki'])
            ->with('success', 'Harga joki berhasil diperbarui.');
    }

    public function destroyJoki(JokiProduct $jokiProduct)
    {
        if ($jokiProduct->logo) {
            Storage::disk('public')->delete($jokiProduct->logo);
        }

        $jokiProduct->delete();

        return redirect()->route('admin.products.index', ['category' => 'Jasa Joki'])
            ->with('success', 'Tier joki berhasil dihapus.');
    }
}
