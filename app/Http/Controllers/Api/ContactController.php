<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
	{
		$data = $request->validate([
			'name' => 'required',
			'company' => 'nullable',
			'email' => 'required|email',
			'phone' => 'required',
			'message' => 'required',
		]);

		Contact::create($data);

		return response()->json([
			'message' => 'Saved successfully'
		]);
	}
}
