<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplicationController extends Controller
{
    public function store(Request $request, Item $item): RedirectResponse
    {
        $user = $request->user();

        $error = DB::transaction(function () use ($user, $item) {
            $locked = Item::whereKey($item->id)->lockForUpdate()->firstOrFail();

            if (! $locked->isPublished()) {
                return 'Подати заявку можна лише на опублікований тренінг.';
            }

            if ($locked->hasStarted()) {
                return 'Тренінг уже розпочався, запис закрито.';
            }

            $existing = Application::where('user_id', $user->id)
                ->where('item_id', $locked->id)
                ->lockForUpdate()
                ->first();

            if ($existing && $existing->isActive()) {
                return 'Ви вже маєте активну заявку на цей тренінг.';
            }

            $active = Application::where('item_id', $locked->id)
                ->where('status', Application::STATUS_ACTIVE)
                ->lockForUpdate()
                ->count();

            if ($active >= $locked->capacity) {
                return 'На жаль, вільних місць більше немає.';
            }

            if ($existing) {
                $existing->update(['status' => Application::STATUS_ACTIVE]);
            } else {
                Application::create([
                    'user_id' => $user->id,
                    'item_id' => $locked->id,
                    'status' => Application::STATUS_ACTIVE,
                ]);
            }

            return null;
        });

        if ($error) {
            return back()->with('error', $error);
        }

        return back()->with('success', 'Заявку успішно подано.');
    }

    public function destroy(Request $request, Application $application): RedirectResponse
    {
        if ($application->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! $application->isActive()) {
            return back()->with('error', 'Заявку вже скасовано.');
        }

        DB::transaction(function () use ($application) {
            Item::whereKey($application->item_id)->lockForUpdate()->first();
            $application->update(['status' => Application::STATUS_CANCELLED]);
        });

        return back()->with('success', 'Заявку скасовано, місце звільнено.');
    }
}
