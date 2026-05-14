<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Event;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class MainController extends Controller
{
    public function test()
    {
        return response()->json([
            'status' => 'success done',
            'message' => 'API working'
        ]);
    }
	
	public function products(Request $request)
	{
		$category = $request->category;

		return Cache::rememberForever('products_' . $category, function () use ($category) {

			$query = Product::with('subCategory:id,slug')
				->where('status', 'active')
				->select(
					'id',
					'name',
					'short_description',
					'image',
					'rating',
					'sub_category_id'
				);

			// ✅ FILTER USING CATEGORY TABLE (SELF RELATION)
			if ($category) {
				$query->whereHas('subCategory', function ($q) use ($category) {
					$q->where('slug', $category);
				});
			}

			return $query->latest()->get()->map(function ($p) {
				return [
					'name' => $p->name,
					'desc' => $p->short_description,
					'img'  => $p->image
						? asset('storage/' . $p->image)
						: null,
					'reviews' => $p->rating ?? 0,

					// ✅ correct URL
					'href' => '/display/' . ($p->subCategory->slug ?? 'product') . '/' . $p->id,
				];
			});
		});
	}

	public function categories()
    {
        $categories = ProjectCategory::where('status', 1)
            ->select('id', 'name', 'slug')
            ->orderBy('name')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $categories
        ]);
    }

    public function projects()
    {
        $projects = Project::with('projectCategory:id,name,slug')
            ->where('status', 1)
            ->select(
                'id',
                'project_category_id',
                'name',
                'pdf'
            )
            ->latest()
            ->get();

        $projects->transform(function ($item) {

            $item->pdf = asset('storage/' . $item->pdf);

            return $item;
        });

        return response()->json([
            'status' => true,
            'data' => $projects
        ]);
    }

	public function events()
    {
        $events = Event::where('status', 'active')
                       ->withCount('images')
                       ->latest()
                       ->get()
                       ->map(function ($event) {
                           $firstImage = $event->images()->first();
                           return [
                               'id'          => $event->id,
                               'name'        => $event->name,
                               'slug'        => Str::slug($event->name) . '-' . $event->id,
                               'description' => $event->description,
                               'images_count'=> $event->images_count,
                               'cover_image' => $firstImage
                                   ? asset('storage/' . $firstImage->image)
                                   : null,
                               'created_at'  => $event->created_at->format('d M Y'),
                           ];
                       });

        return response()->json([
            'status' => true,
            'data'   => $events,
        ]);
    }
	public function events_show($slug)
    {
        $id    = last(explode('-', $slug));
        $event = Event::where('status', 'active')->findOrFail($id);

        $images = $event->images()
                        ->latest()
                        ->get()
                        ->map(function ($image) {
                            return [
                                'id'               => $image->id,
                                'image'            => asset('storage/' . $image->image),
                                'name'             => $image->name,
                                'alt'              => $image->alt ?? $image->name,
                                'mini_description' => $image->mini_description,
                                'uploaded_by'      => $image->createdBy->name ?? null,
                                'uploaded_at'      => $image->created_at->format('d M Y'),
                            ];
                        });

        return response()->json([
            'status' => true,
            'data'   => [
                'id'          => $event->id,
                'name'        => $event->name,
                'description' => $event->description,
                'images'      => $images,
            ],
        ]);
    }

}
