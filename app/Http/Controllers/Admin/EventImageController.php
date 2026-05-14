<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventImage;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class EventImageController extends Controller
{
    private function checkAccess(string $permission)
    {
        if (!auth()->user()->can($permission)) {
            abort(403, 'Access Denied!');
        }
    }
/*
    private function convertToWebp($file): string
    {
        $manager = new ImageManager(new Driver());
        $image = $manager->read($file->getRealPath());
        $filename = 'events/' . uniqid() . '.webp';
        $fullPath = storage_path('app/public/' . $filename);
        if (!file_exists(storage_path('app/public/events'))) {
            mkdir(storage_path('app/public/events'), 0755, true);
        }
        $image->toWebp(90)->save($fullPath);
        return $filename;
    }
	*/
	private function convertToWebp($file): string
	{
		$manager = new ImageManager(new Driver());
		$image = $manager->read($file->getRealPath());
		
		$filename = 'events/' . uniqid() . '_' . time() . rand(100, 999) . '.webp';
		$fullPath = storage_path('app/public/' . $filename);
		
		if (!file_exists(storage_path('app/public/events'))) {
			mkdir(storage_path('app/public/events'), 0755, true);
		}
		
		$image->toWebp(90)->save($fullPath);
		return $filename;
	}

    public function index(Event $event)
    {
        $this->checkAccess('view-events');
        $images = EventImage::with('createdBy')
                            ->where('event_id', $event->id)
                            ->latest()->get();
        return view('admin.events.images.index', compact('event', 'images'));
    }

    public function create(Event $event)
    {
        $this->checkAccess('create-events');
        return view('admin.events.images.create', compact('event'));
    }

   /* public function store(Request $request, Event $event)
    {
        $this->checkAccess('create-events');

        $request->validate([
            'images'   => 'required|array|min:1',
			'images.*' => 'required|file|mimes:jpg,jpeg,png,gif,bmp,webp,svg|max:5120','names.*'             => 'nullable|string|max:255',
            'alts.*'              => 'nullable|string|max:255',
            'mini_descriptions.*' => 'nullable|string',
        ]);

        foreach ($request->file('images') as $i => $file) {
            $path = $this->convertToWebp($file);
            EventImage::create([
                'event_id'         => $event->id,
                'image'            => $path,
                'name'             => $request->names[$i] ?? null,
                'alt'              => $request->alts[$i] ?? null,
                'mini_description' => $request->mini_descriptions[$i] ?? null,
                'created_by'       => auth()->id(),
            ]);
        }

        return redirect()->route('admin.events.images.index', $event)
                         ->with('success', 'Images uploaded successfully!');
    }*/
	
	public function store(Request $request, Event $event)
{
    $this->checkAccess('create-events');

    if (!$request->hasFile('images')) {
        return back()->with('error', 'No images found!');
    }

    foreach ($request->file('images') as $i => $file) {
        if (!$file->isValid()) {
            return back()->with('error', 'Image ' . $i . ' invalid: ' . $file->getErrorMessage());
        }

        $path = $this->convertToWebp($file);

        EventImage::create([
            'event_id'         => $event->id,
            'image'            => $path,
            'name'             => $request->names[$i] ?? null,
            'alt'              => $request->alts[$i] ?? null,
            'mini_description' => $request->mini_descriptions[$i] ?? null,
            'created_by'       => auth()->id(),
        ]);
    }

    return redirect()->route('admin.events.images.index', $event)
                     ->with('success', 'Images uploaded successfully!');
}

    public function destroy(Event $event, EventImage $image)
    {
        $this->checkAccess('delete-events');
        $image->delete();
        return back()->with('success', 'Image deleted successfully!');
    }
}
