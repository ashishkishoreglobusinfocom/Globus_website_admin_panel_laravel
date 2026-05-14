<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Catalog;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
private function checkAccess(string $permission)
    {
        if (!auth()->user()->can($permission)) {
            abort(403, 'Access Denied!');
        }
    }

    public function index()
    {
        $this->checkAccess('view-catalogs');
        $catalogs = Catalog::with('category', 'createdBy', 'updatedBy')->latest()->get();
        return view('admin.catalogs.index', compact('catalogs'));
    }

    public function create()
    {
        $this->checkAccess('create-catalogs');
        $categories = Category::all();
        return view('admin.catalogs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->checkAccess('create-catalogs');

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'alt_name'    => 'nullable|string|max:255',
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'pdf'         => 'required|mimes:pdf|max:5120',
        ]);

        $pdfPath = $request->file('pdf')->store('catalogs', 'public');

        Catalog::create([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'alt_name'    => $request->alt_name,
            'title'       => $request->title,
            'description' => $request->description,
            'pdf'         => $pdfPath,
            'status'      => 'active',
            'created_by'  => auth()->id(),
            'updated_by'  => auth()->id(),
        ]);

        return redirect()->route('admin.catalogs.index')
                         ->with('success', 'Catalog created successfully!');
    }

    public function edit(Catalog $catalog)
    {
        $this->checkAccess('edit-catalogs');
        $categories = Category::all();
        return view('admin.catalogs.edit', compact('catalog', 'categories'));
    }

    public function update(Request $request, Catalog $catalog)
    {
        $this->checkAccess('edit-catalogs');

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'alt_name'    => 'nullable|string|max:255',
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'pdf'         => 'nullable|mimes:pdf|max:5120',
        ]);

        $pdfPath = $catalog->pdf;
        if ($request->hasFile('pdf')) {
            $pdfPath = $request->file('pdf')->store('catalogs', 'public');
        }

        $catalog->update([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'alt_name'    => $request->alt_name,
            'title'       => $request->title,
            'description' => $request->description,
            'pdf'         => $pdfPath,
            'updated_by'  => auth()->id(),
        ]);

        return redirect()->route('admin.catalogs.index')
                         ->with('success', 'Catalog updated successfully!');
    }

    public function toggleStatus(Catalog $catalog)
    {
        $this->checkAccess('edit-catalogs');

        $catalog->update([
            'status'     => $catalog->status === 'active' ? 'inactive' : 'active',
            'updated_by' => auth()->id(),
        ]);

        return back()->with('success', 'Catalog status updated successfully!');
    }

    public function destroy(Catalog $catalog)
    {
        $this->checkAccess('delete-catalogs');
        $catalog->delete();
        return back()->with('success', 'Catalog deleted successfully!');
    }
}
