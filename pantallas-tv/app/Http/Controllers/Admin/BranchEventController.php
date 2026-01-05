<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;

class BranchEventController extends Controller
{
    public function index(Branch $branch)
    {
        $events = $branch->events()
            ->with('video')
            ->orderByDesc('id')
            ->paginate(50);

        return view('admin.branches.events', compact('branch', 'events'));
    }
}
