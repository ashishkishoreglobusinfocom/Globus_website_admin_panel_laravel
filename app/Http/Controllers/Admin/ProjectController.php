<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    private function checkAccess(string $permission)
    {
        if (!auth()->user()->can($permission)) {
            abort(403, 'Access Denied!');
        }
    }

    public function index(Request $request)
    {
        $this->checkAccess('view-projects');

        $query = Project::with('projectCategory', 'createdBy', 'updatedBy');

        if ($request->project_category_id) {
            $query->where('project_category_id', $request->project_category_id);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $projects   = $query->latest()->get();
        $categories = ProjectCategory::all();

        return view('admin.projects.index', compact('projects', 'categories'));
    }

    public function create()
    {
        $this->checkAccess('create-projects');
        $categories = ProjectCategory::where('status', 'active')->get();
        return view('admin.projects.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->checkAccess('create-projects');

        $request->validate([
            'project_category_id' => 'required|exists:project_categories,id',
            'name'                => 'required|string|max:255',
            'pdf'                 => 'required|mimes:pdf|max:10240',
        ]);

        $pdfPath = $request->file('pdf')->store('projects', 'public');

        Project::create([
            'project_category_id' => $request->project_category_id,
            'name'                => $request->name,
            'pdf'                 => $pdfPath,
            'status'              => 'active',
            'created_by'          => auth()->id(),
            'updated_by'          => auth()->id(),
        ]);

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Project created successfully!');
    }

    public function edit(Project $project)
    {
        $this->checkAccess('edit-projects');
        $categories = ProjectCategory::where('status', 'active')->get();
        return view('admin.projects.edit', compact('project', 'categories'));
    }

    public function update(Request $request, Project $project)
    {
        $this->checkAccess('edit-projects');

        $request->validate([
            'project_category_id' => 'required|exists:project_categories,id',
            'name'                => 'required|string|max:255',
            'pdf'                 => 'nullable|mimes:pdf|max:10240',
        ]);

        $pdfPath = $project->pdf;
        if ($request->hasFile('pdf')) {
            $pdfPath = $request->file('pdf')->store('projects', 'public');
        }

        $project->update([
            'project_category_id' => $request->project_category_id,
            'name'                => $request->name,
            'pdf'                 => $pdfPath,
            'updated_by'          => auth()->id(),
        ]);

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Project updated successfully!');
    }

    public function toggleStatus(Project $project)
    {
        $this->checkAccess('edit-projects');
        $project->update([
            'status'     => $project->status === 'active' ? 'inactive' : 'active',
            'updated_by' => auth()->id(),
        ]);
        return back()->with('success', 'Project status updated successfully!');
    }

    public function destroy(Project $project)
    {
        $this->checkAccess('delete-projects');
        $project->delete();
        return back()->with('success', 'Project deleted successfully!');
    }
}
