# Cordova Public College — School Announcement System
## Project Documentation Context for AI (Claude)

This file contains the complete source code, database design, routing structure, and layout pattern of the **Cordova Public College (CPC) — School Announcement System**. 

Provide this file to **Claude** (or any other LLM) along with the instruction: *"Please generate a complete, comprehensive, professional, and well-structured Developer and User Documentation Manual based on this context."*

---

## 1. System Overview & Features

The **CPC School Announcement System** is a custom Laravel-based web application tailored for **Cordova Public College** in Cebu, Philippines. It consists of:
*   **Public Announcement Portal:** A fully responsive bulletin board where students, parents, faculty, and guests can view, search, and filter official CPC school announcements.
*   **Category & Priority Filtering:** Users can dynamically filter announcements by Category (e.g., General, Academic, Sports, Administration, Emergency) and Priority (Low, Normal, High, Urgent).
*   **Secure Admin Management Dashboard:** Fully protected by authentication, allowing administrators to Create (Publish), View, Update (Edit), and Delete announcements.
*   **Aesthetic & Modern UI:** Designed with a curated color scheme representing Cordova Public College, custom CSS typography (Inter font-family), status badges for priority levels, and dynamic layouts.

---

## 2. Directory Structure & Architecture

```text
schoolannouncementsystem/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Admin/
│   │       │   └── AnnouncementController.php   # Admin CRUD Operations
│   │       ├── Auth/
│   │       │   └── LoginController.php          # Login/Logout Auth Logic
│   │       └── AnnouncementController.php       # Public Board Actions
│   └── Models/
│       ├── Announcement.php                     # Announcement Eloquent Model
│       └── User.php                             # User (Admin) Eloquent Model
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   └── 2026_04_24_000001_create_announcements_table.php
│   └── seeders/
│       ├── AnnouncementSeeder.php               # Seed Initial realistic data
│       └── DatabaseSeeder.php                   # Database Entry point seeder
├── public/
│   ├── css/
│   │   └── style.css                            # Core App Design System (18KB)
│   └── images/
│       └── cpc-logo.jpg                         # Official CPC emblem
├── resources/
│   └── views/
│       ├── admin/
│       │   └── announcements/
│       │       ├── create.blade.php             # New Announcement Form
│       │       ├── edit.blade.php               # Edit Announcement Form
│       │       └── index.blade.php              # Admin Dashboard Table View
│       ├── auth/
│       │   └── login.blade.php                  # Authentication Login View
│       ├── layouts/
│       │   └── app.blade.php                    # Master Template Layout
│       ├── announcements.blade.php              # Public Board Grid View
│       └── announcement-show.blade.php          # Single Public View Detail
└── routes/
    └── web.php                                  # Main Application Routing
```

---

## 3. Database Schema & Migrations

### Announcements Table Migration
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->default('General');
            $table->date('date');
            $table->text('content');
            $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
```

### Users Table Migration
```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('email')->unique();
    $table->timestamp('email_verified_at')->nullable();
    $table->string('password');
    $table->rememberToken();
    $table->timestamps();
});
```

---

## 4. Routing System (`routes/web.php`)

```php
<?php

use Illuminate\Support\Facades\Route;

// Redirect homepage to public announcements
Route::get('/', function () {
    return redirect()->route('announcements.index');
});

// Public announcement routes
Route::get('/announcements', [App\Http\Controllers\AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/announcements/{announcement}', [App\Http\Controllers\AnnouncementController::class, 'show'])->name('announcements.show');

// Authentication routes
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// Admin routes (fully secured via auth middleware)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('announcements', App\Http\Controllers\Admin\AnnouncementController::class)->except(['show']);
});
```

---

## 5. Models & Controllers Source Code

### Model: `app/Models/Announcement.php`
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'date',
        'content',
        'priority',
        'is_published',
    ];

    protected $casts = [
        'date' => 'date',
        'is_published' => 'boolean',
    ];
}
```

### Public Controller: `app/Http/Controllers/AnnouncementController.php`
```php
<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    /**
     * Display a listing of published announcements.
     */
    public function index(Request $request)
    {
        $query = Announcement::where('is_published', true);

        // Filter by category if provided
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Filter by priority if provided
        if ($request->has('priority') && $request->priority !== 'all') {
            $query->where('priority', $request->priority);
        }

        // Search functionality
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $announcements = $query->orderByDesc('date')->paginate(9);

        // Get all categories for filter dropdown
        $categories = Announcement::where('is_published', true)
            ->select('category')
            ->distinct()
            ->pluck('category');

        return view('announcements', compact('announcements', 'categories'));
    }

    /**
     * Display a single announcement.
     */
    public function show(Announcement $announcement)
    {
        if (!$announcement->is_published) {
            abort(404);
        }

        return view('announcement-show', compact('announcement'));
    }
}
```

### Admin Controller: `app/Http/Controllers/Admin/AnnouncementController.php`
```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::orderByDesc('date')->paginate(15);
        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('admin.announcements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'required|string|max:100',
            'date'         => 'required|date|after_or_equal:today',
            'content'      => 'required|string',
            'priority'     => 'required|in:low,normal,high,urgent',
            'is_published' => 'sometimes|boolean',
        ]);

        $validated['is_published'] = $request->has('is_published');

        Announcement::create($validated);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement published successfully!');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'required|string|max:100',
            'date'         => 'required|date|after_or_equal:today',
            'content'      => 'required|string',
            'priority'     => 'required|in:low,normal,high,urgent',
            'is_published' => 'sometimes|boolean',
        ]);

        $validated['is_published'] = $request->has('is_published');

        $announcement->update($validated);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement updated successfully!');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement deleted successfully!');
    }
}
```

### Auth Controller: `app/Http/Controllers/Auth/LoginController.php`
```php
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.announcements.index'))
                ->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('announcements.index')
            ->with('success', 'Logged out successfully!');
    }
}
```

---

## 6. Seed Data (`database/seeders/AnnouncementSeeder.php`)

```php
Announcement::create([
    'title' => 'Welcome Back to School — SY 2026–2027!',
    'category' => 'General',
    'date' => '2026-09-01',
    'content' => 'We are excited to welcome all students, faculty, and staff back for a brand-new academic year! Please check your class schedules on the student portal and attend the opening ceremony on September 3 at 8:00 AM in the main auditorium.',
    'priority' => 'high',
    'is_published' => true,
]);

Announcement::create([
    'title' => 'Parent-Teacher Conference Schedule',
    'category' => 'Academic',
    'date' => '2026-09-15',
    'content' => 'Parent-Teacher conferences will be held on September 15–16 from 9:00 AM to 4:00 PM. Parents may sign up for a time slot through the school portal or by contacting the registrar\'s office directly.',
    'priority' => 'normal',
    'is_published' => true,
]);

Announcement::create([
    'title' => 'Emergency: Typhoon Alert — Classes Suspended',
    'category' => 'Emergency',
    'date' => '2026-09-20',
    'content' => 'Due to Typhoon Signal No. 2 raised over the province, all classes at all levels are SUSPENDED effective immediately. Stay safe and monitor official announcements. Classes will resume once the signal is lowered.',
    'priority' => 'urgent',
    'is_published' => true,
]);
```

Default credentials seeded:
*   Email: `test@example.com`
*   Password: Seeded by UserFactory rules (default is usually `password`).

---

## 7. Templates & Master Layout Summary (`resources/views/layouts/app.blade.php`)

*   **Custom Theme Stylesheet:** Embedded in `public/css/style.css`.
*   **Google Font:** Preloaded **Inter** font-family.
*   **Header Navigation:** Fully dynamic depending on user authentication status (`@auth` reveals admin options, user profile card, and logout; `@else` reveals simple public link and admin log-in page).
*   **Toast / Alerts System:** Automatically captures `session('success')` notifications for modern flash messaging on CRUD and Authentication cycles.
*   **Footer Tagline:** "Cordova Public College — Cordova, Cebu, Philippines. Servire Populum."

---

## 8. Requested Guidelines for Claude to Generate the Final Document

Please generate a professional, beautifully formatted, comprehensive documentation manual that includes the following sections:

1.  **Title Page & Table of Contents** (using elegant markdown tags).
2.  **Executive Summary & System Architecture**: Explain how Laravel is used, MVC patterns mapping to announcements, middleware/security boundaries, and database design.
3.  **Detailed Database Schema Reference**: Create beautifully formatted tables listing all fields, types, indexes, defaults, and relations.
4.  **Route & Endpoint Reference**: Detail every URI pattern, controller method mapping, middleware coverage, named routes, and HTTP methods.
5.  **User Manual for Administrators**:
    *   Logging in with `test@example.com` / `password`.
    *   Managing announcements (Creating with category/priority selections, toggle publication state, editing, and secure removal operations).
6.  **Developer Deployment & Setup Guide**:
    *   Prerequisites (PHP 8.2+, Composer, MySQL/MariaDB, Apache/XAMPP).
    *   Steps: `composer install`, `.env` configuration, `php artisan key:generate`, `php artisan migrate --seed`, and launching the development server via `php artisan serve`.
7.  **Visual and Design System Specifications**: Detail the styling approach used, focusing on semantic class naming, color palettes, responsive flexboxes/grid systems, and priority level color-coding (red/urgent, orange/high, blue/normal, gray/low).

Ensure the generated documentation is comprehensive, ready-to-use, and highly technical.
