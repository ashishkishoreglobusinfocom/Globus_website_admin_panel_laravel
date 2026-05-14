<?php
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserPermissionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\CatalogController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\SystemController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\EventImageController;
use App\Http\Controllers\Admin\ProjectCategoryController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SupportRequestController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BlogTagController;
use App\Http\Controllers\Admin\BlogCommentController;

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Sab logged in users — dashboard
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});



// Permission based — jo bhi user ko permission di hai
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/save', [SettingController::class, 'save'])->name('settings.save');
    Route::post('/settings/logo', [SettingController::class, 'uploadLogo'])->name('settings.logo');
	
	Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
	Route::get('/contacts/export-excel', [ContactController::class, 'exportExcel'])->name('contacts.excel');
	Route::get('/contacts/export-pdf', [ContactController::class, 'exportPdf'])->name('contacts.pdf');
	
	Route::resource('categories', CategoryController::class)->except(['show']);
	Route::resource('pages', PageController::class)->except(['show']);	
	
	Route::resource('catalogs', CatalogController::class)->except(['show']);
	Route::post('catalogs/{catalog}/toggle-status', [CatalogController::class, 'toggleStatus'])->name('catalogs.toggle-status');
	
	Route::resource('products', ProductController::class)->except(['show']);
	Route::post('products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');
	Route::get('/get-subcategories/{id}', [CategoryController::class, 'getSubcategories']);
	
	Route::resource('notifications', NotificationController::class)->except(['show']);
	Route::post('notifications/{notification}/toggle-status', [NotificationController::class, 'toggleStatus'])->name('notifications.toggle-status');
	
	Route::resource('events', EventController::class)->except(['show']);
	Route::post('events/{event}/toggle-status', [EventController::class, 'toggleStatus'])->name('events.toggle-status');
	Route::get('events/{event}/images', [EventImageController::class, 'index'])->name('events.images.index');
	Route::get('events/{event}/images/create', [EventImageController::class, 'create'])->name('events.images.create');
	Route::post('events/{event}/images', [EventImageController::class, 'store'])->name('events.images.store');
	Route::delete('events/{event}/images/{image}', [EventImageController::class, 'destroy'])->name('events.images.destroy');
	
	Route::resource('project-categories', ProjectCategoryController::class)->except(['show']);
	Route::post('project-categories/{projectCategory}/toggle-status', [ProjectCategoryController::class, 'toggleStatus'])->name('project-categories.toggle-status');
	Route::resource('projects', ProjectController::class)->except(['show']);
	Route::post('projects/{project}/toggle-status', [ProjectController::class, 'toggleStatus'])->name('projects.toggle-status');
	
	
	Route::get('support', [SupportRequestController::class, 'index'])->name('support.index');
	Route::get('support/create', [SupportRequestController::class, 'create'])->name('support.create');
	Route::post('support', [SupportRequestController::class, 'store'])->name('support.store');
	Route::get('support/{support}', [SupportRequestController::class, 'show'])->name('support.show');
	Route::post('support/{support}/status', [SupportRequestController::class, 'updateStatus'])->name('support.status');
	Route::get('support/export/csv', [SupportRequestController::class, 'exportCsv'])->name('support.csv');
	Route::delete('support/{support}', [SupportRequestController::class, 'destroy'])->name('support.destroy');
	
	Route::resource('blogs', BlogController::class)->except(['show']);
	Route::post('blogs/{blog}/toggle-status', [BlogController::class, 'toggleStatus'])->name('blogs.toggle-status');
	Route::get('blog-tags', [BlogTagController::class, 'index'])->name('blog-tags.index');
	Route::post('blog-tags', [BlogTagController::class, 'store'])->name('blog-tags.store');
	Route::delete('blog-tags/{blogTag}', [BlogTagController::class, 'destroy'])->name('blog-tags.destroy');
	Route::get('blog-comments', [BlogCommentController::class, 'index'])->name('blog-comments.index');
	Route::post('blog-comments/{blogComment}/status', [BlogCommentController::class, 'updateStatus'])->name('blog-comments.status');
	Route::delete('blog-comments/{blogComment}', [BlogCommentController::class, 'destroy'])->name('blog-comments.destroy');

});


// Sirf Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/permissions', [UserPermissionController::class, 'index'])->name('permissions.index');
    Route::get('/permissions/{user}/edit', [UserPermissionController::class, 'edit'])->name('permissions.edit');
    Route::put('/permissions/{user}', [UserPermissionController::class, 'update'])->name('permissions.update');
	
	Route::get('/system', [SystemController::class, 'index'])->name('system.index');
	Route::post('/system/cache', [SystemController::class, 'clearCache'])->name('system.cache');
	Route::post('/system/route', [SystemController::class, 'clearRoute'])->name('system.route');
	Route::post('/system/config', [SystemController::class, 'clearConfig'])->name('system.config');
	Route::post('/system/view', [SystemController::class, 'clearView'])->name('system.view');
	Route::post('/system/all', [SystemController::class, 'clearAll'])->name('system.all');

   
});

require __DIR__.'/auth.php';