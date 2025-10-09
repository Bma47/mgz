<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Models\Activities;


class MagKanoonController extends Controller
{

    public function index()
    {
        $activities = []; // جلب الأنشطة الحقيقية إذا لزم
        $pdfs = []; // جلب ملفات PDF الحقيقية إذا لزم

        $latestIssues = \App\Models\Pdf::latest()->paginate(4);
        $latestActivity = \App\Models\Activities::latest()->paginate(4);

        return view('mag-kanoon.index', compact('latestActivity','activities', 'pdfs', 'latestIssues'));
    }

//    public function index()
//    {
//        $pdfs = Post::with('user')
//            ->orderBy('created_at', 'desc')
//            ->paginate(1);
//
//        // جلب النشاطات للعرض في قسم النشاطات
//        $activities = Post::with('user')
//            ->orderBy('created_at', 'desc')
//            ->paginate(1);
//
//        return view('mag-kanoon.index', compact('pdfs', 'activities'));
//    }





    public function about()
    {
        return view('mag-kanoon.about');
    }

    public function activity()
    {
        return view('mag-kanoon.activity');
    }


    public function issue()
    {
        return view('mag-kanoon.issue');
    }


    public function management()
    {
        return view('mag-kanoon.management');
    }
public function contact(){
        return view('mag-kanoon.contact');
}

    public function FeaturedContent(){
        return view('mag-kanoon.FeaturedContent');
    }
    public function questions(){
        return view('mag-kanoon.questions');
    }

    public function aboutus(){
        return view('mag-kanoon.aboutus');
    }





}
