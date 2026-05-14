<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Catalog;
use App\Models\Page;
use App\Models\Notification;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [];

        if (auth()->user()->can('view-users')) {
            $stats['users'] = User::count();
        }
        if (auth()->user()->can('view-products')) {
            $stats['products']         = Product::count();
            $stats['active_products']  = Product::where('status', 'active')->count();
        }
        if (auth()->user()->can('view-categories')) {
            $stats['categories']    = Category::whereNull('parent_id')->count();
            $stats['subcategories'] = Category::whereNotNull('parent_id')->count();
        }
        if (auth()->user()->can('view-catalogs')) {
            $stats['catalogs'] = Catalog::count();
        }
        if (auth()->user()->can('view-pages')) {
            $stats['pages']           = Page::count();
            $stats['published_pages'] = Page::where('status', 'published')->count();
        }
        if (auth()->user()->can('view-notifications')) {
            $stats['notifications']        = Notification::count();
            $stats['active_notifications'] = Notification::where('status', 'active')->count();
        }
        if (auth()->user()->can('view-contacts')) {
            $stats['contacts']        = Contact::count();
            $stats['today_contacts']  = Contact::whereDate('created_at', today())->count();
        }
		if (auth()->user()->can('view-events')) {
			$stats['events'] = \App\Models\Event::count();
			$stats['event_images'] = \App\Models\EventImage::count();
		}
		
		if (auth()->user()->can('view-projects')) {
			$stats['projects'] = \App\Models\Project::count();
		}
		if (auth()->user()->can('view-support')) {
			$stats['support_new']   = \App\Models\SupportRequest::where('status', 'new')->count();
			$stats['support_total'] = \App\Models\SupportRequest::count();
		}	
		
		if (auth()->user()->can('view-blogs')) {
			$stats['blogs']            = \App\Models\Blog::count();
			$stats['published_blogs']  = \App\Models\Blog::where('status', 'published')->count();
			$stats['pending_comments'] = \App\Models\BlogComment::where('status', 'pending')->count();
		}
		

        return view('admin.dashboard', compact('stats'));
    }
}
