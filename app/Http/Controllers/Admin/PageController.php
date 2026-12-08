<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $query = Page::query();

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $pages = $query->orderBy('sort_order')->paginate(20);

        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:pages',
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'type' => 'required|in:page,legal,about,contact',
            'is_published' => 'boolean',
            'show_in_footer' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        Page::create([
            'title' => $request->title,
            'slug' => $request->slug ?? Str::slug($request->title),
            'content' => $request->content,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'type' => $request->type,
            'is_published' => $request->is_published ?? false,
            'show_in_footer' => $request->show_in_footer ?? false,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Pagina creata con successo!');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['nullable', 'string', Rule::unique('pages')->ignore($page->id)],
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'type' => 'required|in:page,legal,about,contact',
            'is_published' => 'boolean',
            'show_in_footer' => 'boolean',
            'sort_order' => 'nullable|integer',
        ]);

        $page->update($request->all());

        return redirect()->route('admin.pages.index')->with('success', 'Pagina aggiornata con successo!');
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', 'Pagina eliminata con successo!');
    }
}
