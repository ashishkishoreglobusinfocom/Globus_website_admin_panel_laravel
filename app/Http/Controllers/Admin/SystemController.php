<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\Request;

class SystemController extends Controller
{
public function index()
    {
        return view('admin.system.index');
    }

    public function clearCache()
    {
        Artisan::call('cache:clear');
        return back()->with('success', 'Application cache cleared successfully!');
    }

    public function clearRoute()
    {
        Artisan::call('route:clear');
        return back()->with('success', 'Route cache cleared successfully!');
    }

    public function clearConfig()
    {
        Artisan::call('config:clear');
        return back()->with('success', 'Config cache cleared successfully!');
    }

    public function clearView()
    {
        Artisan::call('view:clear');
        return back()->with('success', 'View cache cleared successfully!');
    }

    public function clearAll()
    {
        Artisan::call('optimize:clear');
        return back()->with('success', 'All cache cleared successfully!');
    }
}
