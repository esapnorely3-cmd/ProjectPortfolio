
<?php

use App\Http\Controllers\ProjectController;
use App\Http\Middleware\EnsureUserIsOwner;
use App\Models\Project;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'profile' => [
            'name' => 'ESAPN',
            'role' => 'Full-Stack Developer',
            'bio' => 'I build practical, polished web applications with Laravel and Vue.',
            'location' => 'Philippines',
        ],
        'skills' => [
            'Laravel',
            'Vue',
            'TypeScript',
            'PostgreSQL',
            'Tailwind CSS',
            'Git',
        ],
        'projects' => Project::query()
            ->latest()
            ->limit(3)
            ->get([
                'id',
                'title',
                'summary',
                'technologies',
                'project_url',
                'source_url',
                'created_at',
            ]),
    ]);
})->name('home');

Route::middleware([
    'auth',
    'verified',
    EnsureUserIsOwner::class,
])->group(function () {

    Route::get('dashboard', [ProjectController::class, 'index'])
        ->name('dashboard');

    Route::post('projects', [ProjectController::class, 'store'])
        ->name('projects.store');

    Route::put('projects/{project}', [ProjectController::class, 'update'])
        ->name('projects.update');

    Route::delete('projects/{project}', [ProjectController::class, 'destroy'])
        ->name('projects.destroy');

});

require __DIR__.'/settings.php';
