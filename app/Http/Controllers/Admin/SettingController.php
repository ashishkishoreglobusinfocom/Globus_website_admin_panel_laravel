<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
	
	private function checkAccess()
    {
        if (!auth()->user()->can('view-settings')) {
            abort(403, 'Access Denied!');
        }
    }
	
     public function index()
    {
		$this->checkAccess();
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function save(Request $request)
    {
		$this->checkAccess();
        $key   = $request->key;
        $value = $request->value;

        Setting::set($key, $value);

        return back()->with('success_' . $key, ucfirst(str_replace('_', ' ', $key)) . ' saved successfully!');
    }

    public function uploadLogo(Request $request)
    {
		 $this->checkAccess();
		//dd($request->all(), $request->hasFile('logo'));
        $request->validate([
           // 'logo' => 'required|image|mimes:jpg,jpeg,png,svg|max:2048',
			'logo' => 'required|file|max:2048',
        ]);

        $path = $request->file('logo')->store('logos', 'public');
        Setting::set('logo', $path);

        return back()->with('success_logo', 'Logo uploaded successfully!');
    }
}
