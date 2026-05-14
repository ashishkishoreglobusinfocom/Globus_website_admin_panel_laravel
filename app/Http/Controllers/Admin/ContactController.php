<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
	private function checkAccess()
    {
        if (!auth()->user()->can('view-contacts')) {
            abort(403, 'Access Denied!');
        }
    }

    public function index(Request $request)
    {
        $this->checkAccess();

        $query = Contact::query();

        // Date filter
        if ($request->from) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->to) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $contacts = $query->latest()->get();

        return view('admin.contacts.index', compact('contacts'));
    }

    public function exportExcel(Request $request)
    {
        $this->checkAccess();

        if (!auth()->user()->can('export-contacts')) {
            abort(403, 'Access Denied!');
        }

        $query = Contact::query();

        if ($request->from) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->to) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $contacts = $query->latest()->get();

        $filename = 'contacts_' . now()->format('Y_m_d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($contacts) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Company', 'Email', 'Phone', 'Message', 'Date']);
            foreach ($contacts as $c) {
                fputcsv($file, [
                    $c->id,
                    $c->name,
                    $c->company,
                    $c->email,
                    $c->phone,
                    $c->message,
                    $c->created_at->format('d/m/Y H:i'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $this->checkAccess();

        if (!auth()->user()->can('export-contacts')) {
            abort(403, 'Access Denied!');
        }

        $query = Contact::query();

        if ($request->from) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->to) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $contacts = $query->latest()->get();

        return view('admin.contacts.pdf', compact('contacts'));
    }
}
