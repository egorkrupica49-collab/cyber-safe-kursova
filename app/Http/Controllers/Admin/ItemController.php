<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(): View
    {
        $items = Item::with('category')
            ->withCount(['applications', 'activeApplications'])
            ->latest()
            ->paginate(15);

        return view('admin.items.index', compact('items'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.items.create', ['item' => new Item(['status' => Item::STATUS_DRAFT, 'capacity' => 20]), 'categories' => $categories]);
    }

    public function store(StoreItemRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('items', 'public');
        }

        $item = new Item($data);
        $item->created_by = $request->user()->id;
        $item->save();

        return redirect()->route('admin.items.index')->with('success', 'Тренінг «'.$item->title.'» створено.');
    }

    public function show(Item $item): View
    {
        $item->load(['category', 'author'])->loadCount(['applications', 'activeApplications']);

        return view('admin.items.show', compact('item'));
    }

    public function edit(Item $item): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.items.edit', compact('item', 'categories'));
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            if ($item->image_path) {
                Storage::disk('public')->delete($item->image_path);
            }
            $data['image_path'] = $request->file('image')->store('items', 'public');
        }

        $item->update($data);

        return redirect()->route('admin.items.index')->with('success', 'Зміни збережено.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        if ($item->applications()->exists()) {
            $item->update(['status' => Item::STATUS_ARCHIVED]);

            return redirect()->route('admin.items.index')
                ->with('error', 'Тренінг має заявки, тому його не видалено, а переведено в архів.');
        }

        if ($item->image_path) {
            Storage::disk('public')->delete($item->image_path);
        }

        $item->delete();

        return redirect()->route('admin.items.index')->with('success', 'Тренінг видалено.');
    }

    public function status(Request $request, Item $item): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Item::STATUSES))],
        ]);

        $item->update(['status' => $data['status']]);

        return back()->with('success', 'Статус змінено на «'.$item->statusLabel().'».');
    }

    public function applications(Item $item): View
    {
        $applications = $item->applications()->with('user')->latest()->get();
        $item->loadCount('activeApplications');

        return view('admin.items.applications', compact('item', 'applications'));
    }
}
