<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use Illuminate\Http\Request;

/** Admin moderation of community alerts. */
class AlertController extends Controller
{
    public function index(Request $request)
    {
        $alerts = Alert::with('reporter')->withCount('confirmations')->search($request->q)
            ->latest()->paginate(10)->withQueryString();

        return view('admin.alerts.index', compact('alerts'));
    }

    public function destroy(Alert $alert)
    {
        $alert->delete();

        return back()->with('success', 'Alert removed.');
    }
}
