<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class CabinetController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $applications = $user->applications()
            ->with('item.category')
            ->latest()
            ->get();

        return view('cabinet', compact('user', 'applications'));
    }
}
