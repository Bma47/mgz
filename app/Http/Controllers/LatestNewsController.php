<?php

namespace App\Http\Controllers;

use App\Models\LatestNews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LatestNewsController extends Controller
{
    /**
     * Display the latest news settings.
     */
    public function index()
    {
        $latestNews = LatestNews::first();
        return view('admin.settings.latest-news', compact('latestNews'));
    }

    /**
     * Update the latest news settings.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'facebook_link' => 'nullable|url',
            'youtube_link' => 'nullable|url',
        ]);

        $latestNews = LatestNews::first();

        if (!$latestNews) {
            $latestNews = new LatestNews();
        }

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($latestNews->image) {
                Storage::disk('public')->delete($latestNews->image);
            }

            $imagePath = $request->file('image')->store('latest_news', 'public');
            $validated['image'] = $imagePath;
        }

        $latestNews->fill($validated);
        $latestNews->save();

        return redirect()->route('admin.settings.latest-news')
            ->with('success', 'Latest news settings updated successfully.');
    }
}
