<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\ScreenEvent;
use Illuminate\Http\Request;

class ScreenEventController extends Controller
{
    public function index(Request $request)
    {
        $code = trim((string) $request->get('code', ''));
        $type = trim((string) $request->get('type', ''));

        $q = ScreenEvent::query()
            ->with(['branch', 'video'])
            ->latest();

        if ($code !== '') {
            $q->whereHas('branch', fn($b) => $b->where('code', $code));
        }

        if ($type !== '') {
            $q->where('event_type', $type);
        }

        $events = $q->paginate(50)->withQueryString();

        $branches = Branch::query()
            ->orderBy('code')
            ->get(['id', 'code', 'name']);

        return view('admin.events.index', compact('events', 'branches', 'code', 'type'));
    }
}
