<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdController extends Controller
{
    public function index()
    {
        $ads = Ad::orderBy('priority', 'desc')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.ads.index', compact('ads'));
    }

    public function create()
    {
        return view('admin.ads.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:banner,video_preroll,video_midroll,sidebar',
            'image_url' => 'nullable|url',
            'video_url' => 'nullable|url',
            'click_url' => 'nullable|url',
            'html_code' => 'nullable|string',
            'position' => 'nullable|string|max:50',
            'duration' => 'nullable|integer|min:1',
            'priority' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
        ]);

        Ad::create($request->all());

        return redirect()->route('admin.ads.index')->with('success', 'Pubblicità creata con successo!');
    }

    public function edit(Ad $ad)
    {
        return view('admin.ads.edit', compact('ad'));
    }

    public function update(Request $request, Ad $ad)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:banner,video_preroll,video_midroll,sidebar',
            'image_url' => 'nullable|url',
            'video_url' => 'nullable|url',
            'click_url' => 'nullable|url',
            'html_code' => 'nullable|string',
            'position' => 'nullable|string|max:50',
            'duration' => 'nullable|integer|min:1',
            'priority' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
        ]);

        $ad->update($request->all());

        return redirect()->route('admin.ads.index')->with('success', 'Pubblicità aggiornata con successo!');
    }

    public function destroy(Ad $ad)
    {
        $ad->delete();
        return redirect()->route('admin.ads.index')->with('success', 'Pubblicità eliminata con successo!');
    }

    public function toggle(Ad $ad)
    {
        $ad->update(['is_active' => !$ad->is_active]);
        return back()->with('success', $ad->is_active ? 'Pubblicità attivata!' : 'Pubblicità disattivata!');
    }

    public function statistics()
    {
        $ads = Ad::orderBy('impressions', 'desc')->get();
        $totalImpressions = $ads->sum('impressions');
        $totalClicks = $ads->sum('clicks');
        $ctr = $totalImpressions > 0 ? round(($totalClicks / $totalImpressions) * 100, 2) : 0;

        return view('admin.ads.statistics', compact('ads', 'totalImpressions', 'totalClicks', 'ctr'));
    }

    public function click(Ad $ad)
    {
        $ad->recordClick();
        if ($ad->click_url) {
            return redirect($ad->click_url);
        }
        return back();
    }
}
