<?php

namespace App\Http\Controllers;

use App\Models\PdfActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PdfActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pdfActivities = PdfActivity::latest()->paginate(9);
        return view('pdf-activities.index', compact('pdfActivities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pdf-activities.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'file_path' => 'nullable|mimes:pdf|max:10240',
        ]);

        $data = [
            'title' => $request->title,
        ];

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $coverImagePath = $request->file('cover_image')->store('pdf-activities/covers', 'public');
            $data['cover_image'] = $coverImagePath;
        }

        // Handle PDF file upload
        if ($request->hasFile('file_path')) {
            $pdfPath = $request->file('file_path')->store('pdf-activities/files', 'public');
            $data['file_path'] = $pdfPath;
        }

        PdfActivity::create($data);

        return redirect()->route('pdf-activities.index')
            ->with('success', 'تم إنشاء النشاط بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(PdfActivity $pdfActivity)
    {
        return view('pdf-activities.show', compact('pdfActivity'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PdfActivity $pdfActivity)
    {
        return view('pdf-activities.edit', compact('pdfActivity'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PdfActivity $pdfActivity)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'file_path' => 'nullable|mimes:pdf|max:10240',
        ]);

        $data = [
            'title' => $request->title,
        ];

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old image if exists
            if ($pdfActivity->cover_image) {
                Storage::disk('public')->delete($pdfActivity->cover_image);
            }

            $coverImagePath = $request->file('cover_image')->store('pdf-activities/covers', 'public');
            $data['cover_image'] = $coverImagePath;
        }

        // Handle PDF file upload
        if ($request->hasFile('file_path')) {
            // Delete old file if exists
            if ($pdfActivity->file_path) {
                Storage::disk('public')->delete($pdfActivity->file_path);
            }

            $pdfPath = $request->file('file_path')->store('pdf-activities/files', 'public');
            $data['file_path'] = $pdfPath;
        }

        $pdfActivity->update($data);

        return redirect()->route('pdf-activities.index')
            ->with('success', 'تم تحديث النشاط بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PdfActivity $pdfActivity)
    {
        // Delete associated files
        if ($pdfActivity->cover_image) {
            Storage::disk('public')->delete($pdfActivity->cover_image);
        }

        if ($pdfActivity->file_path) {
            Storage::disk('public')->delete($pdfActivity->file_path);
        }

        $pdfActivity->delete();

        return redirect()->route('pdf-activities.index')
            ->with('success', 'تم حذف النشاط بنجاح');
    }


    public function download($id): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        // الحصول على النشاط من قاعدة البيانات
        $activity = PdfActivity::findOrFail($id);

        // التأكد من وجود اسم الملف
        if (!$activity->pdf_filename) {
            abort(404, 'File path not set for this activity');
        }

        // مسار الملف الكامل
        $fullPath = storage_path('app/public/' . $activity->pdf_filename);

        // التحقق من وجود الملف فعلياً
        if (!file_exists($fullPath)) {
            abort(404, 'File does not exist at path: ' . $activity->pdf_filename);
        }

        // اسم الملف عند التحميل
        $filename = 'activity-' . $activity->id . '.pdf';

        // إرجاع الملف كرد تحميل
        return response()->download($fullPath, $filename);
    }


}
