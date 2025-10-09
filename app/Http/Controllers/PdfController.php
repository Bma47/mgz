<?php

namespace App\Http\Controllers;

use App\Models\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PdfController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pdfs = Pdf::latest()->paginate(4);
        return view('pdfs.index', compact('pdfs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pdfs.create');
    }
    
        public function showPdf()
    {
        $activities = []; // جلب الأنشطة الحقيقية إذا لزم
        $pdfs = []; // جلب ملفات PDF الحقيقية إذا لزم

        $latestIssues = \App\Models\Pdf::latest()->paginate(4);
        $latestActivity = \App\Models\Activities::latest()->paginate(4);

        return view('mag-kanoon.index', compact('latestActivity','activities', 'pdfs', 'latestIssues'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'file' => 'required|file|mimes:pdf|max:20480', // 20MB max
            'cover_image' => 'nullable|image|max:5120', // 5MB max
            'header_image' => 'nullable|image|max:5120', // 5MB max
            'youtube_link' => 'nullable|url',
            'instagram_link' => 'nullable|url',
        ]);

        $data = $request->all();

        // Handle file uploads
        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('pdfs', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        if ($request->hasFile('header_image')) {
            $data['header_image'] = $request->file('header_image')->store('headers', 'public');
        }

        Pdf::create($data);

        return redirect()->route('pdfs.index')->with('success', 'تم إضافة الإصدار بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pdf $pdf)
    {
        return view('pdfs.show', compact('pdf'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pdf $pdf)
    {
        return view('pdfs.edit', compact('pdf'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pdf $pdf)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'file' => 'nullable|file|mimes:pdf|max:20480', // 20MB max
            'cover_image' => 'nullable|image|max:5120', // 5MB max
            'header_image' => 'nullable|image|max:5120', // 5MB max
            'youtube_link' => 'nullable|url',
            'instagram_link' => 'nullable|url',
        ]);

        $data = $request->except(['_token', '_method', 'file', 'cover_image', 'header_image']);

        // Handle file uploads
        if ($request->hasFile('file')) {
            // Delete old file if exists
            if ($pdf->file && Storage::disk('public')->exists($pdf->file)) {
                Storage::disk('public')->delete($pdf->file);
            }
            $data['file'] = $request->file('file')->store('pdfs', 'public');
        }

        if ($request->hasFile('cover_image')) {
            // Delete old image if exists
            if ($pdf->cover_image && Storage::disk('public')->exists($pdf->cover_image)) {
                Storage::disk('public')->delete($pdf->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        if ($request->hasFile('header_image')) {
            // Delete old image if exists
            if ($pdf->header_image && Storage::disk('public')->exists($pdf->header_image)) {
                Storage::disk('public')->delete($pdf->header_image);
            }
            $data['header_image'] = $request->file('header_image')->store('headers', 'public');
        }

        $pdf->update($data);

        return redirect()->route('pdfs.index')->with('success', 'تم تحديث الإصدار بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pdf $pdf)
    {
        // Delete associated files
        if ($pdf->file && Storage::disk('public')->exists($pdf->file)) {
            Storage::disk('public')->delete($pdf->file);
        }

        if ($pdf->cover_image && Storage::disk('public')->exists($pdf->cover_image)) {
            Storage::disk('public')->delete($pdf->cover_image);
        }

        if ($pdf->header_image && Storage::disk('public')->exists($pdf->header_image)) {
            Storage::disk('public')->delete($pdf->header_image);
        }

        $pdf->delete();

        return redirect()->route('pdfs.index')->with('success', 'تم حذف الإصدار بنجاح');
    }

    /**
     * Download the PDF file.
     */
    public function download(Pdf $pdf)
    
    
    {
                $pdf->increment('download_count');

        if ($pdf->file && Storage::disk('public')->exists($pdf->file)) {
            return Storage::disk('public')->download($pdf->file, $pdf->title . '.pdf');
        }

        return back()->with('error', 'الملف غير موجود');
    }
}
