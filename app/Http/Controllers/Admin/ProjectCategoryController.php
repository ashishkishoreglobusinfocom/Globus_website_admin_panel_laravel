<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class ProjectCategoryController extends Controller
{
	private function checkAccess(string $permission)
    {
        if (!auth()->user()->can($permission)) {
            abort(403, 'Access Denied!');
        }
    }

    public function index()
    {
        $this->checkAccess('view-project-categories');
        $categories = ProjectCategory::with('createdBy', 'updatedBy')
                                     ->withCount('projects')
                                     ->latest()->get();
        return view('admin.project-categories.index', compact('categories'));
    }

    public function create()
    {
        $this->checkAccess('create-project-categories');
        return view('admin.project-categories.create');
    }

    public function store(Request $request)
    {
        $this->checkAccess('create-project-categories');

        $request->validate([
            'name' => 'required|string|max:255|unique:project_categories,name',
        ]);

        ProjectCategory::create([
            'name'       => $request->name,
            'slug'       => Str::slug($request->name),
            'status'     => 'active',
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('admin.project-categories.index')
                         ->with('success', 'Project category created successfully!');
    }

    public function edit(ProjectCategory $projectCategory)
    {
        $this->checkAccess('edit-project-categories');
        return view('admin.project-categories.edit', compact('projectCategory'));
    }

    public function update(Request $request, ProjectCategory $projectCategory)
    {
        $this->checkAccess('edit-project-categories');

        $request->validate([
            'name' => 'required|string|max:255|unique:project_categories,name,' . $projectCategory->id,
        ]);

        $projectCategory->update([
            'name'       => $request->name,
            'slug'       => Str::slug($request->name),
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('admin.project-categories.index')
                         ->with('success', 'Project category updated successfully!');
    }

    public function toggleStatus(ProjectCategory $projectCategory)
    {
        $this->checkAccess('edit-project-categories');
        $projectCategory->update([
            'status'     => $projectCategory->status === 'active' ? 'inactive' : 'active',
            'updated_by' => auth()->id(),
        ]);
        return back()->with('success', 'Status updated successfully!');
    }

    public function destroy(ProjectCategory $projectCategory)
    {
        $this->checkAccess('delete-project-categories');
        $projectCategory->delete();
        return back()->with('success', 'Project category deleted successfully!');
    }
}
