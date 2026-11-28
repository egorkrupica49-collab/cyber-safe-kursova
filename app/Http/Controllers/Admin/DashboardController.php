<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Item;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $latest = Application::with(['user', 'item'])->latest()->take(8)->get();
        $drafts = Item::where('status', Item::STATUS_DRAFT)->count();
        $upcoming = Item::published()->upcoming()->count();

        return view('admin.dashboard', compact('latest', 'drafts', 'upcoming'));
    }

    public function stats(): View
    {
        $stats = [
            'items' => Item::count(),
            'published' => Item::published()->count(),
            'users' => User::where('role', User::ROLE_USER)->count(),
            'active' => Application::where('status', Application::STATUS_ACTIVE)->count(),
            'cancelled' => Application::where('status', Application::STATUS_CANCELLED)->count(),
        ];

        $top = Item::with('category')
            ->withCount('activeApplications')
            ->orderByDesc('active_applications_count')
            ->orderBy('title')
            ->take(5)
            ->get();

        return view('admin.stats', compact('stats', 'top'));
    }
}
