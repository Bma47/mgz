<?php

namespace App\Http\Controllers;

use App\Models\Activities;
use App\Models\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = activities::orderBy('created_at', 'desc')->paginate(4);
        return view('activities.index', compact('activities'));
    }

    public function create()
    {
        return view('activities.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf|max:60000',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'header_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'description' => 'required|string|max:10000',
            'youtube_link' => 'nullable|string|url',
            'instagram_link' => 'nullable|string|url',
        ]);

        $activity = new activities();
        $activity->title = $request->title;
        $activity->description = $request->description;
        $activity->youtube_link = $request->youtube_link ? $request->youtube_link : null;
        $activity->instagram_link = $request->instagram_link ? $request->instagram_link : null;

        $pdfPath = $request->file('file')->store('activities/files', 'public');
        $activity->file_path = $pdfPath;

        if ($request->hasFile('cover_image')) {
            $imagePath = $request->file('cover_image')->store('activities/covers', 'public');
            $activity->cover_image = $imagePath;
        }

        if ($request->hasFile('header_image')) {
            $headerImagePath = $request->file('header_image')->store('activities/headers', 'public');
            $activity->header_image = $headerImagePath;
        }

        $activity->save();

        return redirect()->route('activities.index')->with('success', 'تمت إضافة النشاط بنجاح');
    }

    public function show(activities $activity)
    {
        return view('activities.show', compact('activity'));
    }

    public function edit(activities $activity)
    {
        return view('activities.edit', compact('activity'));
    }

    public function update(Request $request, Activities $activity)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:10000',
            'file' => 'nullable|file|mimes:pdf|max:6000',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'header_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'youtube_link' => 'nullable|string|url',
            'instagram_link' => 'nullable|string|url',
        ]);

        // تحديث العنوان والوصف
        $activity->title = $request->title;
        $activity->description = $request->description;
        $activity->youtube_link = $request->youtube_link ? $request->youtube_link : null;
        $activity->instagram_link = $request->instagram_link ? $request->instagram_link : null;

        // التعامل مع ملف PDF
        if ($request->hasFile('file')) {
            if ($activity->file_path) {
                Storage::disk('public')->delete($activity->file_path);
            }

            $pdfPath = $request->file('file')->store('activities/files', 'public');
            $activity->file_path = $pdfPath;
        }

        // التعامل مع صورة الغلاف
        if ($request->hasFile('cover_image')) {
            if ($activity->cover_image) {
                Storage::disk('public')->delete($activity->cover_image);
            }

            $imagePath = $request->file('cover_image')->store('activities/covers', 'public');
            $activity->cover_image = $imagePath;
        }

        // التعامل مع صورة الهيدر
        if ($request->hasFile('header_image')) {
            if ($activity->header_image) {
                Storage::disk('public')->delete($activity->header_image);
            }

            $headerImagePath = $request->file('header_image')->store('activities/headers', 'public');
            $activity->header_image = $headerImagePath;
        }

        $activity->save();

        return redirect()->route('activities.edit', $activity)
            ->with('success', 'تم تحديث النشاط بنجاح 🎉');
    }

    public function destroy(activities $activity)
    {
        if ($activity->file_path) {
            Storage::disk('public')->delete($activity->file_path);
        }

        if ($activity->cover_image) {
            Storage::disk('public')->delete($activity->cover_image);
        }

        if ($activity->header_image) {
            Storage::disk('public')->delete($activity->header_image);
        }

        $activity->delete();

        return redirect()->route('activities.index')->with('success', 'تم حذف النشاط بنجاح');
    }

    public function download($id)
    {
        $activity = Activities::findOrFail($id);

        if (!$activity->file_path) {
            abort(404, 'File path not set for this activity');
        }

        $fullPath = storage_path('app/public/' . $activity->file_path);

        if (!file_exists($fullPath)) {
            abort(404, 'File does not exist at path: ' . $activity->file_path);
        }

        $filename = $activity->title . '.pdf';
        return response()->download($fullPath, $filename);
    }
}
