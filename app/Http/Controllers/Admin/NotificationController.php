<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class NotificationController extends Controller
{
	 private function checkAccess(string $permission)
		{
			if (!auth()->user()->can($permission)) {
				abort(403, 'Access Denied!');
			}
		}

    private function convertToWebp($file): string
    {
        $manager = new ImageManager(new Driver());
        $image = $manager->read($file->getRealPath());
        $filename = 'notifications/' . uniqid() . '.webp';
        $fullPath = storage_path('app/public/' . $filename);
        if (!file_exists(storage_path('app/public/notifications'))) {
            mkdir(storage_path('app/public/notifications'), 0755, true);
        }
        $image->toWebp(90)->save($fullPath);
        return $filename;
    }

    public function index()
    {
        $this->checkAccess('view-notifications');
        $notifications = Notification::with('createdBy', 'updatedBy')->latest()->get();
        return view('admin.notifications.index', compact('notifications'));
    }

    public function create()
    {
        $this->checkAccess('create-notifications');
        return view('admin.notifications.create');
    }

    public function store(Request $request)
    {
        $this->checkAccess('create-notifications');

        $request->validate([
            'title'       => 'required|string|max:255',
            'type'        => 'required|in:pdf,image,content,url,youtube',
            'content'     => 'required_if:type,content',
            'file'        => 'required_if:type,pdf|required_if:type,image|nullable|max:5120',
            'url'         => 'required_if:type,url|nullable|url',
            'youtube_url' => 'required_if:type,youtube|nullable|url',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            if ($request->type === 'image') {
                $filePath = $this->convertToWebp($request->file('file'));
            } else {
                $filePath = $request->file('file')->store('notifications', 'public');
            }
        }

        Notification::create([
            'title'       => $request->title,
            'type'        => $request->type,
            'content'     => $request->content,
            'file'        => $filePath,
            'url'         => $request->url,
            'youtube_url' => $request->youtube_url,
            'status'      => 'active',
            'created_by'  => auth()->id(),
            'updated_by'  => auth()->id(),
        ]);

        return redirect()->route('admin.notifications.index')
                         ->with('success', 'Notification created successfully!');
    }

    public function edit(Notification $notification)
    {
        $this->checkAccess('edit-notifications');
        return view('admin.notifications.edit', compact('notification'));
    }

    public function update(Request $request, Notification $notification)
    {
        $this->checkAccess('edit-notifications');

        $request->validate([
            'title'       => 'required|string|max:255',
            'type'        => 'required|in:pdf,image,content,url,youtube',
            'content'     => 'required_if:type,content',
            'url'         => 'required_if:type,url|nullable|url',
            'youtube_url' => 'required_if:type,youtube|nullable|url',
        ]);

        $filePath = $notification->file;
        if ($request->hasFile('file')) {
            if ($request->type === 'image') {
                $filePath = $this->convertToWebp($request->file('file'));
            } else {
                $filePath = $request->file('file')->store('notifications', 'public');
            }
        }

        $notification->update([
            'title'       => $request->title,
            'type'        => $request->type,
            'content'     => $request->content,
            'file'        => $filePath,
            'url'         => $request->url,
            'youtube_url' => $request->youtube_url,
            'updated_by'  => auth()->id(),
        ]);

        return redirect()->route('admin.notifications.index')
                         ->with('success', 'Notification updated successfully!');
    }

    public function toggleStatus(Notification $notification)
    {
        $this->checkAccess('edit-notifications');
        $notification->update([
            'status'     => $notification->status === 'active' ? 'inactive' : 'active',
            'updated_by' => auth()->id(),
        ]);
        return back()->with('success', 'Notification status updated successfully!');
    }

    public function destroy(Notification $notification)
    {
        $this->checkAccess('delete-notifications');
        $notification->delete();
        return back()->with('success', 'Notification deleted successfully!');
    }
}
