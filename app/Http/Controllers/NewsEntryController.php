<?php

namespace App\Http\Controllers;

use App\Models\NewsEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsEntryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $newsEntries = NewsEntry::latest()->get();
        return view('admin.news.index', compact('newsEntries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'paragraph' => 'required|string',
            'youtube_link' => 'nullable|url',
            'podcast_link' => 'nullable|url',
            'download_file' => 'nullable|file|max:10240',
            'browse_link' => 'nullable|url',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('news_images', 'public');
            $validated['image'] = $imagePath;
        }

        if ($request->hasFile('download_file')) {
            $filePath = $request->file('download_file')->store('downloads', 'public');
            $validated['download_file'] = $filePath;
        }

        NewsEntry::create($validated);

        return redirect()->route('admin.news.index')
            ->with('success', 'News entry created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(NewsEntry $newsEntry)
    {
        return view('admin.news.show', compact('newsEntry'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(NewsEntry $newsEntry)
    {
        return view('admin.news.edit', compact('newsEntry'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NewsEntry $newsEntry)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'paragraph' => 'required|string',
            'youtube_link' => 'nullable|url',
            'podcast_link' => 'nullable|url',
            'download_file' => 'nullable|file|max:10240',
            'browse_link' => 'nullable|url',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($newsEntry->image) {
                Storage::disk('public')->delete($newsEntry->image);
            }

            $imagePath = $request->file('image')->store('news_images', 'public');
            $validated['image'] = $imagePath;
        }

        if ($request->hasFile('download_file')) {
            // Delete old file
            if ($newsEntry->download_file) {
                Storage::disk('public')->delete($newsEntry->download_file);
            }

            $filePath = $request->file('download_file')->store('downloads', 'public');
            $validated['download_file'] = $filePath;
        }

        $newsEntry->update($validated);

        return redirect()->route('admin.news.index')
            ->with('success', 'News entry updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NewsEntry $newsEntry)
    {
        // Delete associated files
        if ($newsEntry->image) {
            Storage::disk('public')->delete($newsEntry->image);
        }

        if ($newsEntry->download_file) {
            Storage::disk('public')->delete($newsEntry->download_file);
        }

        $newsEntry->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'News entry deleted successfully.');
    }
}
