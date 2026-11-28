<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $items = Item::published()
            ->upcoming()
            ->with('category')
            ->withCount('activeApplications')
            ->orderBy('starts_at')
            ->take(6)
            ->get();

        $categories = Category::withCount(['items' => fn ($q) => $q->published()])->get();

        return view('home', compact('items', 'categories'));
    }
}
