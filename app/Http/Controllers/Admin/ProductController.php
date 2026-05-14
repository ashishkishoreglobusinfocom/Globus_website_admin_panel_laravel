<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;


class ProductController extends Controller
{
   private function checkAccess(string $permission)
    {
        if (!auth()->user()->can($permission)) {
            abort(403, 'Access Denied!');
        }
    }

	private function convertToWebp($file): string
	{
		$manager = new ImageManager(new Driver());
		$image = $manager->read($file->getRealPath());
		
		$filename = 'products/' . uniqid() . '.webp';
		$fullPath = storage_path('app/public/' . $filename);

		if (!file_exists(storage_path('app/public/products'))) {
			mkdir(storage_path('app/public/products'), 0755, true);
		}

		$image->toWebp(90)->save($fullPath);
		return $filename;
	}

    public function index(Request $request)
    {
        $this->checkAccess('view-products');

        $query = Product::with('category', 'subCategory', 'createdBy');

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->sub_category_id) {
            $query->where('sub_category_id', $request->sub_category_id);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->rating) {
            $query->where('rating', $request->rating);
        }

        $products   = $query->latest()->get();
        $categories = Category::whereNull('parent_id')->get();
        $subCategories = Category::whereNotNull('parent_id')->get();

        return view('admin.products.index', compact('products', 'categories', 'subCategories'));
    }

    public function create()
    {
        $this->checkAccess('create-products');
        $categories = Category::whereNull('parent_id')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->checkAccess('create-products');

        $request->validate([
            'category_id'       => 'required|exists:categories,id',
            'sub_category_id'   => 'nullable|exists:categories,id',
            'name'              => 'required|string|max:255',
            'alt_name'          => 'nullable|string|max:255',
            'image'             => 'nullable|image|max:5120',
            'short_description' => 'nullable|string',
            'long_description'  => 'nullable|string',
            'meta_title'        => 'nullable|string|max:255',
            'meta_description'  => 'nullable|string',
            'meta_keywords'     => 'nullable|string',
            'rating'            => 'required|numeric|min:0|max:5',
            'status'            => 'required|in:active,inactive',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->convertToWebp($request->file('image'));
        }

        Product::create([
            'category_id'       => $request->category_id,
            'sub_category_id'   => $request->sub_category_id ?? null,
            'name'              => $request->name,
            'alt_name'          => $request->alt_name,
            'image'             => $imagePath,
            'short_description' => $request->short_description,
            'long_description'  => $request->long_description,
            'meta_title'        => $request->meta_title,
            'meta_description'  => $request->meta_description,
            'meta_keywords'     => $request->meta_keywords,
            'rating'            => $request->rating,
            'status'            => $request->status,
            'created_by'        => auth()->id(),
            'updated_by'        => auth()->id(),
        ]);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product created successfully!');
    }

    public function edit(Product $product)
    {
        $this->checkAccess('edit-products');
        $categories    = Category::whereNull('parent_id')->get();
        $subCategories = Category::where('parent_id', $product->category_id)->get();
        return view('admin.products.edit', compact('product', 'categories', 'subCategories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->checkAccess('edit-products');

        $request->validate([
            'category_id'       => 'required|exists:categories,id',
            'sub_category_id'   => 'nullable|exists:categories,id',
            'name'              => 'required|string|max:255',
            'alt_name'          => 'nullable|string|max:255',
            'image'             => 'nullable|image|max:5120',
            'short_description' => 'nullable|string',
            'long_description'  => 'nullable|string',
            'meta_title'        => 'nullable|string|max:255',
            'meta_description'  => 'nullable|string',
            'meta_keywords'     => 'nullable|string',
            'rating'            => 'required|numeric|min:0|max:5',
            'status'            => 'required|in:active,inactive',
        ]);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            $imagePath = $this->convertToWebp($request->file('image'));
        }

        $product->update([
            'category_id'       => $request->category_id,
            'sub_category_id'   => $request->sub_category_id ?? null,
            'name'              => $request->name,
            'alt_name'          => $request->alt_name,
            'image'             => $imagePath,
            'short_description' => $request->short_description,
            'long_description'  => $request->long_description,
            'meta_title'        => $request->meta_title,
            'meta_description'  => $request->meta_description,
            'meta_keywords'     => $request->meta_keywords,
            'rating'            => $request->rating,
            'updated_by'        => auth()->id(),
        ]);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product updated successfully!');
    }

    public function toggleStatus(Product $product)
    {
        $this->checkAccess('edit-products');
        $product->update([
            'status'     => $product->status === 'active' ? 'inactive' : 'active',
            'updated_by' => auth()->id(),
        ]);
        return back()->with('success', 'Product status updated successfully!');
    }

    public function destroy(Product $product)
    {
        $this->checkAccess('delete-products');
        $product->delete();
        return back()->with('success', 'Product deleted successfully!');
    }
}
