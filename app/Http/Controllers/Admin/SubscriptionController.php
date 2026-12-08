<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{
    public function index()
    {
        $subscriptions = Subscription::orderBy('sort_order')->get();
        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    public function create()
    {
        return view('admin.subscriptions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:subscriptions',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'billing_cycle' => 'required|in:monthly,yearly',
            'duration_days' => 'required|integer|min:1',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'nullable|integer',
            'features' => 'nullable|array',
        ]);

        $subscription = Subscription::create([
            'name' => $request->name,
            'slug' => $request->slug ?? Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'billing_cycle' => $request->billing_cycle,
            'duration_days' => $request->duration_days,
            'is_active' => $request->is_active ?? true,
            'is_featured' => $request->is_featured ?? false,
            'sort_order' => $request->sort_order ?? 0,
            'features' => $request->features ?? [],
        ]);

        return redirect()->route('admin.subscriptions.index')->with('success', 'Piano creato con successo!');
    }

    public function edit(Subscription $subscription)
    {
        return view('admin.subscriptions.edit', compact('subscription'));
    }

    public function update(Request $request, Subscription $subscription)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => ['nullable', 'string', Rule::unique('subscriptions')->ignore($subscription->id)],
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'billing_cycle' => 'required|in:monthly,yearly',
            'duration_days' => 'required|integer|min:1',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'nullable|integer',
            'features' => 'nullable|array',
        ]);

        $subscription->update($request->all());

        return redirect()->route('admin.subscriptions.index')->with('success', 'Piano aggiornato con successo!');
    }

    public function destroy(Subscription $subscription)
    {
        if ($subscription->users()->count() > 0) {
            return back()->with('error', 'Impossibile eliminare: ci sono utenti associati a questo piano!');
        }

        $subscription->delete();

        return redirect()->route('admin.subscriptions.index')->with('success', 'Piano eliminato con successo!');
    }
}
