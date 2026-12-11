<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlertRequest;
use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/** Module 2: Community Alerts with the "Same here" confirmation. */
class AlertController extends Controller
{
    public function index(Request $request)
    {
        $alerts = Alert::with('reporter')
            ->withCount('confirmations')
            ->search($request->q)
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->when($request->area, fn ($q, $a) => $q->where('area', 'like', "%{$a}%"))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('alerts.index', compact('alerts'));
    }

    public function create()
    {
        return view('alerts.create');
    }

    public function store(AlertRequest $request)
    {
        $request->user()->alerts()->create($request->validated());

        return redirect()->route('alerts.index')->with('success', 'Alert reported. Thank you!');
    }

    public function show(Alert $alert)
    {
        $alert->load('reporter')->loadCount('confirmations');
        $confirmed = $alert->isConfirmedBy(auth()->user());

        return view('alerts.show', compact('alert', 'confirmed'));
    }

    public function edit(Alert $alert)
    {
        Gate::authorize('update', $alert);

        return view('alerts.edit', compact('alert'));
    }

    public function update(AlertRequest $request, Alert $alert)
    {
        Gate::authorize('update', $alert);
        $alert->update($request->validated());

        return redirect()->route('alerts.show', $alert)->with('success', 'Alert updated.');
    }

    public function destroy(Alert $alert)
    {
        Gate::authorize('delete', $alert);
        $alert->delete();

        return redirect()->route('alerts.index')->with('success', 'Alert deleted.');
    }

    /** "Same here" toggle: press once to confirm, press again to undo. */
    public function confirm(Request $request, Alert $alert)
    {
        abort_if($alert->status === 'resolved', 403, 'This alert is already resolved.');

        // toggle() inserts/removes the pivot row; the unique index prevents double votes.
        $alert->confirmations()->toggle($request->user()->id);

        return back();
    }

    /** Owner (or admin) flips active <-> resolved. */
    public function resolve(Alert $alert)
    {
        Gate::authorize('update', $alert);
        $alert->update(['status' => $alert->status === 'active' ? 'resolved' : 'active']);

        return back()->with('success', 'Alert status updated.');
    }
}
