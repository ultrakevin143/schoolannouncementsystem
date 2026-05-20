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
