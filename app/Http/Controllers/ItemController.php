<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'exists:categories,slug'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ], [
            'category.exists' => 'Такої категорії не існує.',
            'date_to.after_or_equal' => 'Кінцева дата не може бути раніше початкової.',
        ]);

        $items = Item::published()
            ->with('category')
            ->withCount('activeApplications')
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where('title', 'like', '%'.$term.'%'))
            ->when($filters['category'] ?? null, fn ($q, $slug) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->when($filters['date_from'] ?? null, fn ($q, $date) => $q->whereDate('starts_at', '>=', $date))
            ->when($filters['date_to'] ?? null, fn ($q, $date) => $q->whereDate('starts_at', '<=', $date))
            ->orderBy('starts_at')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('items.index', compact('items', 'categories', 'filters'));
    }

    public function show(Request $request, Item $item): View
    {
        if (! $item->isPublished() && ! $request->user()?->isAdmin()) {
            abort(404);
        }

        $item->load('category')->loadCount('activeApplications');

        $userApplication = $request->user()
            ? Application::where('user_id', $request->user()->id)->where('item_id', $item->id)->first()
            : null;

        return view('items.show', compact('item', 'userApplication'));
    }
}
