<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SupportRequest;
use Illuminate\Http\Request;

class SupportRequestController extends Controller
{
	public function store(Request $request)
    {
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
            'source'          => 'website',
            'created_by'      => null,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Support request submitted successfully!',
        ]);
    }
}
