<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportRequest;
use Illuminate\Http\Request;

class SupportRequestController extends Controller
{
private function checkAccess(string $permission)
    {
        if (!auth()->user()->can($permission)) {
            abort(403, 'Access Denied!');
        }
    }

    public function index(Request $request)
    {
        $this->checkAccess('view-support');

        $query = SupportRequest::with('createdBy');

        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->source) {
            $query->where('source', $request->source);
        }
        if ($request->from) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->to) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        $requests = $query->latest()->get();

        return view('admin.support.index', compact('requests'));
    }

    public function create()
    {
        $this->checkAccess('create-support');
        return view('admin.support.create');
    }

    public function store(Request $request)
    {
        $this->checkAccess('create-support');

        $request->validate([
            'name'            => 'required|string|max:255',
            'phone'           => 'required|digits:10',
            'email'           => 'required|email',
            'product_details' => 'required|string',
            'address'         => 'nullable|string',
            'message'         => 'required|string',
        ]);

        SupportRequest::create([
            'name'            => $request->name,
            'phone'           => $request->phone,
            'email'           => $request->email,
            'product_details' => $request->product_details,
            'address'         => $request->address,
            'message'         => $request->message,
            'status'          => 'new',
            'ip_address'      => $request->ip(),
            'source'          => 'admin',
            'created_by'      => auth()->id(),
        ]);

        return redirect()->route('admin.support.index')
                         ->with('success', 'Support request created successfully!');
    }

    public function show(SupportRequest $support)
    {
        $this->checkAccess('view-support');
        return view('admin.support.show', compact('support'));
    }

    public function updateStatus(Request $request, SupportRequest $support)
    {
        $this->checkAccess('manage-support');

        $request->validate([
            'status' => 'required|in:new,in-progress,resolved',
        ]);

        $support->update(['status' => $request->status]);

        return back()->with('success', 'Status updated successfully!');
    }

    public function exportCsv(Request $request)
    {
        $this->checkAccess('view-support');

        $query = SupportRequest::with('createdBy');

        if ($request->status) $query->where('status', $request->status);
        if ($request->from)   $query->whereDate('created_at', '>=', $request->from);
        if ($request->to)     $query->whereDate('created_at', '<=', $request->to);

        $requests = $query->latest()->get();

        $filename = 'support_requests_' . now()->format('Y_m_d') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($requests) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Phone', 'Email', 'Product Details', 'Address', 'Message', 'Status', 'Source', 'IP', 'Created By', 'Date']);
            foreach ($requests as $r) {
                fputcsv($file, [
                    $r->id,
                    $r->name,
                    $r->phone,
                    $r->email,
                    $r->product_details,
                    $r->address,
                    $r->message,
                    $r->status,
                    $r->source,
                    $r->ip_address,
                    $r->createdBy->name ?? 'Website',
                    $r->created_at->format('d/m/Y H:i'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function destroy(SupportRequest $support)
    {
        $this->checkAccess('manage-support');
        $support->delete();
        return back()->with('success', 'Request deleted successfully!');
    }
}
